<?php

namespace App\Console\Commands;

use App\Jobs\SendWhatsAppReminderJob;
use App\Models\Reminder;
use App\Models\Schedule;
use App\Models\Content;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SendContentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:content-reminders {--force : Force send reminders even if not time}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send WhatsApp reminders for content schedules';

    protected $whatsappService;

    /**
     * Create a new command instance.
     */
    public function __construct(WhatsAppService $whatsappService)
    {
        parent::__construct();
        $this->whatsappService = $whatsappService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Starting content reminder process...');
        Log::info('Content reminder command started');

        try {
            // Get pending reminders that are due
            $pendingReminders = $this->getPendingReminders();

            if ($pendingReminders->isEmpty()) {
                $this->info('✅ No pending reminders found.');
                Log::info('No pending reminders found');
                return Command::SUCCESS;
            }

            $this->info("📋 Found {$pendingReminders->count()} pending reminders");
            
            $processed = 0;
            $queued = 0;
            $errors = 0;

            foreach ($pendingReminders as $reminder) {
                try {
                    $result = $this->processReminder($reminder);
                    
                    if ($result === 'queued') {
                        $queued++;
                    } elseif ($result === 'processed') {
                        $processed++;
                    }
                    
                    // Show progress
                    $this->output->progressAdvance();
                    
                } catch (\Exception $e) {
                    $errors++;
                    $this->error("Error processing reminder {$reminder->id}: " . $e->getMessage());
                    Log::error('Error processing reminder', [
                        'reminder_id' => $reminder->id,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            $this->output->progressFinish();

            // Show summary
            $this->info('📊 Summary:');
            $this->line("   • Queued for processing: {$queued}");
            $this->line("   • Processed directly: {$processed}");
            $this->line("   • Errors: {$errors}");

            Log::info('Content reminder command completed', [
                'total_reminders' => $pendingReminders->count(),
                'queued' => $queued,
                'processed' => $processed,
                'errors' => $errors
            ]);

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Command failed: ' . $e->getMessage());
            Log::error('Content reminder command failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Command::FAILURE;
        }
    }

    /**
     * Get pending reminders that are due for sending
     */
    private function getPendingReminders()
    {
        $forceMode = $this->option('force');
        $now = Carbon::now();

        $query = Reminder::with(['schedule.content.team', 'user'])
            ->where('status', 'pending')
            ->where('delivery_method', 'whatsapp');

        if (!$forceMode) {
            // Only get reminders that are due
            $query->where('reminder_time', '<=', $now);
        }

        return $query->get();
    }

    /**
     * Process a single reminder
     */
    private function processReminder(Reminder $reminder)
    {
        $schedule = $reminder->schedule;
        $content = $schedule->content;
        $user = $reminder->user;

        // Validate required data
        if (!$content || !$user) {
            throw new \Exception('Missing required data for reminder');
        }

        // Check if user has phone number
        if (!$reminder->phone_number && !$user->phone) {
            throw new \Exception('No phone number available for user');
        }

        // Set phone number if not already set
        if (!$reminder->phone_number && $user->phone) {
            $reminder->phone_number = $user->phone;
            $reminder->save();
        }

        // Generate message if not set
        if (!$reminder->message) {
            $reminder->message = $this->generateReminderMessage($content, $schedule, $user);
            $reminder->save();
        }

        // Check if WhatsApp is available
        if (!$this->whatsappService->isConnected() && config('whatsapp.mode') !== 'simulation') {
            // Try to initialize WhatsApp service
            if (!$this->whatsappService->initialize()) {
                throw new \Exception('WhatsApp service not available');
            }
        }

        // Queue the job for background processing
        dispatch(new SendWhatsAppReminderJob($reminder->id));

        return 'queued';
    }

    /**
     * Generate reminder message
     */
    private function generateReminderMessage($content, $schedule, $user)
    {
        $template = config('whatsapp.reminder.default_message_template');
        
        $replacements = [
            '{content_title}' => $content->title ?? 'Konten',
            '{schedule_time}' => $schedule->schedule_time ? 
                $schedule->schedule_time->format('d/m/Y H:i') : 'Unknown',
            '{team_name}' => $content->team->name ?? 'Team',
            '{platform}' => $content->platform ?? 'Unknown',
            '{user_name}' => $user->name ?? 'Team Member'
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }

    /**
     * Get statistics about reminders
     */
    private function getReminderStatistics()
    {
        return [
            'total_pending' => Reminder::where('status', 'pending')->count(),
            'total_sent' => Reminder::where('status', 'sent')->count(),
            'total_failed' => Reminder::where('status', 'failed')->count(),
            'total_retry' => Reminder::where('status', 'retry')->count(),
            'due_today' => Reminder::whereDate('reminder_time', Carbon::today())
                ->where('status', 'pending')->count(),
        ];
    }

    /**
     * Show reminder statistics
     */
    private function showStatistics()
    {
        $stats = $this->getReminderStatistics();
        
        $this->info('📊 Reminder Statistics:');
        $this->table(
            ['Status', 'Count'],
            [
                ['Pending', $stats['total_pending']],
                ['Sent', $stats['total_sent']],
                ['Failed', $stats['total_failed']],
                ['Retry', $stats['total_retry']],
                ['Due Today', $stats['due_today']],
            ]
        );
    }
}
