<?php

namespace App\Jobs;

use App\Services\WhatsAppService;
use App\Models\Reminder;
use App\Models\Schedule;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendWhatsAppReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 300; // 5 minutes
    public $tries = 3;
    public $backoff = [30, 60, 120]; // 30s, 1m, 2m

    protected $reminderId;
    protected $whatsappService;

    /**
     * Create a new job instance.
     */
    public function __construct($reminderId)
    {
        $this->reminderId = $reminderId;
        $this->queue = config('whatsapp.queue.queue_name', 'whatsapp-reminders');
    }

    /**
     * Execute the job.
     */
    public function handle(WhatsAppService $whatsappService)
    {
        try {
            Log::info('Processing WhatsApp reminder job', [
                'reminder_id' => $this->reminderId,
                'job_id' => $this->job?->getJobId()
            ]);

            $this->whatsappService = $whatsappService;

            // Get the reminder
            $reminder = Reminder::find($this->reminderId);
            
            if (!$reminder) {
                Log::warning('Reminder not found', ['reminder_id' => $this->reminderId]);
                return;
            }

            // Check if reminder is still pending
            if (!$reminder->isPending()) {
                Log::info('Reminder already processed', [
                    'reminder_id' => $this->reminderId,
                    'status' => $reminder->status
                ]);
                return;
            }

            // Initialize WhatsApp service
            if (!$this->whatsappService->initialize()) {
                throw new \Exception('Failed to initialize WhatsApp service');
            }

            // Send the reminder
            $result = $this->whatsappService->sendReminder($reminder);

            // Handle the result
            if ($result['success']) {
                Log::info('WhatsApp reminder sent successfully', [
                    'reminder_id' => $this->reminderId,
                    'phone_number' => $reminder->phone_number,
                    'message_id' => $result['message_id'] ?? null
                ]);
            } else {
                // Handle failure
                $this->handleFailure($reminder, $result['error'] ?? 'Unknown error');
            }

        } catch (\Exception $e) {
            Log::error('WhatsApp reminder job failed', [
                'reminder_id' => $this->reminderId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Try to get reminder and mark as failed
            try {
                $reminder = Reminder::find($this->reminderId);
                if ($reminder && $reminder->isPending()) {
                    $this->handleFailure($reminder, $e->getMessage());
                }
            } catch (\Exception $innerException) {
                Log::error('Failed to handle job failure', [
                    'reminder_id' => $this->reminderId,
                    'error' => $innerException->getMessage()
                ]);
            }

            // Re-throw the exception to trigger retry mechanism
            throw $e;
        }
    }

    /**
     * Handle job failure
     */
    private function handleFailure(Reminder $reminder, $errorMessage)
    {
        try {
            // Increment retry count
            $reminder->incrementRetry();

            // Check if we should retry
            if ($reminder->canRetry()) {
                // Mark as retry and schedule retry
                $reminder->update([
                    'status' => 'retry',
                    'error_message' => $errorMessage,
                    'last_retry_at' => now()
                ]);

                // Schedule retry with delay
                $retryDelay = config('whatsapp.reminder.retry_delay', 300);
                
                dispatch(new self($reminder->id))
                    ->delay(now()->addSeconds($retryDelay));

                Log::info('WhatsApp reminder scheduled for retry', [
                    'reminder_id' => $reminder->id,
                    'retry_count' => $reminder->retry_count,
                    'next_retry_in' => $retryDelay . ' seconds'
                ]);

            } else {
                // Max retries reached, mark as failed
                $reminder->markAsFailed($errorMessage);
                
                Log::error('WhatsApp reminder failed permanently', [
                    'reminder_id' => $reminder->id,
                    'final_retry_count' => $reminder->retry_count,
                    'error' => $errorMessage
                ]);

                // Could trigger notification to admin here
                // dispatch(new NotifyAdminOfFailedReminder($reminder));
            }

        } catch (\Exception $e) {
            Log::error('Failed to handle reminder failure', [
                'reminder_id' => $reminder->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception)
    {
        Log::error('WhatsApp reminder job completely failed', [
            'reminder_id' => $this->reminderId,
            'exception' => $exception->getMessage(),
            'attempts' => $this->attempts()
        ]);

        // Could trigger admin notification here
        // dispatch(new NotifyAdminOfFailedReminder($this->reminderId));
    }

    /**
     * Calculate the number of seconds to wait before retrying the job.
     */
    public function backoff()
    {
        return $this->backoff;
    }
}
