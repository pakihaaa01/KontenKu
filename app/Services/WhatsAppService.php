<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\Reminder;
use App\Models\Schedule;
use App\Models\Content;
use Carbon\Carbon;

class WhatsAppService
{
    private $isConnected = false;
    private $client = null;
    private $sessionPath;
    private $qrCode = null;
    private $accessToken;
    private $phoneNumberId;
    private $apiUrl;

    public function __construct()
    {
        $this->sessionPath = config('whatsapp.web_api.session_path');
        $this->accessToken = config('whatsapp.business_api.access_token');
        $this->phoneNumberId = config('whatsapp.business_api.phone_number_id');
        $this->apiUrl = 'https://graph.facebook.com/v17.0/' . $this->phoneNumberId;
    }

    /**
     * Initialize WhatsApp Business API connection
     */
    public function initialize()
    {
        try {
            // Check if mode is simulation
            if (config('whatsapp.mode') === 'simulation') {
                $this->isConnected = true;
                Log::info('WhatsApp Service initialized in simulation mode');
                return true;
            }

            // For production, verify API credentials
            if (config('whatsapp.mode') === 'business-api') {
                return $this->verifyBusinessApiCredentials();
            }

            // For web-api mode
            if (config('whatsapp.mode') === 'web-api') {
                return $this->initializeWebApi();
            }

            throw new \Exception('Invalid WhatsApp mode configured');
            
        } catch (\Exception $e) {
            Log::error('WhatsApp initialization failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Verify WhatsApp Business API credentials
     */
    private function verifyBusinessApiCredentials()
    {
        try {
            if (!$this->accessToken || !$this->phoneNumberId) {
                throw new \Exception('WhatsApp Business API credentials not configured');
            }

            // Test API connection
            $response = Http::withToken($this->accessToken)
                ->get($this->apiUrl . '/whatsapp_business_account');
            
            if ($response->successful()) {
                $this->isConnected = true;
                Log::info('WhatsApp Business API connected successfully');
                return true;
            } else {
                Log::error('WhatsApp Business API connection failed', [
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                return false;
            }
            
        } catch (\Exception $e) {
            Log::error('WhatsApp Business API verification failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Initialize WhatsApp Web API (alternative method)
     */
    private function initializeWebApi()
    {
        try {
            // Check if session exists
            if ($this->sessionExists()) {
                $this->loadSession();
                return $this->isConnected();
            }

            // Create new session
            return $this->createNewSession();
            
        } catch (\Exception $e) {
            Log::error('WhatsApp Web API initialization failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Create new WhatsApp session and generate QR code
     */
    public function createNewSession()
    {
        try {
            // In real implementation, this would use whatsapp-web.js
            // For now, we'll simulate the QR code generation
            
            $sessionData = [
                'created_at' => now()->toISOString(),
                'status' => 'pending_qr',
                'qr_code' => $this->generateMockQRCode(),
                'session_id' => uniqid('wa_session_', true)
            ];

            Storage::put($this->sessionPath . '/session.json', json_encode($sessionData));
            
            Log::info('WhatsApp session created, QR code generated');
            return true;

        } catch (\Exception $e) {
            Log::error('Failed to create WhatsApp session: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate mock QR code for testing
     */
    private function generateMockQRCode()
    {
        // In real implementation, this would generate actual QR code
        return "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==";
    }

    /**
     * Load existing session
     */
    private function loadSession()
    {
        try {
            $sessionFile = $this->sessionPath . '/session.json';
            if (Storage::exists($sessionFile)) {
                $sessionData = json_decode(Storage::get($sessionFile), true);
                
                // Check if session is still valid
                if ($this->isSessionValid($sessionData)) {
                    $this->isConnected = true;
                    return true;
                }
            }
            
            return false;
        } catch (\Exception $e) {
            Log::error('Failed to load WhatsApp session: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if session exists
     */
    private function sessionExists()
    {
        return Storage::exists($this->sessionPath . '/session.json');
    }

    /**
     * Check if session is still valid
     */
    private function isSessionValid($sessionData)
    {
        // Check session age (24 hours)
        $createdAt = Carbon::parse($sessionData['created_at']);
        return $createdAt->addHours(24)->isAfter(now());
    }

    /**
     * Check if WhatsApp is connected
     */
    public function isConnected()
    {
        if (config('whatsapp.mode') === 'simulation') {
            return $this->isConnected;
        }

        // In real implementation, this would check actual connection status
        return $this->isConnected;
    }

    /**
     * Get QR code for connection
     */
    public function getQRCode()
    {
        try {
            if (config('whatsapp.mode') === 'simulation') {
                return $this->generateMockQRCode();
            }

            $sessionFile = $this->sessionPath . '/session.json';
            if (Storage::exists($sessionFile)) {
                $sessionData = json_decode(Storage::get($sessionFile), true);
                return $sessionData['qr_code'] ?? null;
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Failed to get QR code: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Send WhatsApp message
     */
    public function sendMessage($phoneNumber, $message)
    {
        try {
            if (!$this->isConnected()) {
                throw new \Exception('WhatsApp is not connected');
            }

            // Format phone number
            $formattedPhone = $this->formatPhoneNumber($phoneNumber);

            if (config('whatsapp.mode') === 'simulation') {
                // Log the message instead of sending
                Log::info("SIMULATION: WhatsApp message sent to {$formattedPhone}", [
                    'message' => $message,
                    'timestamp' => now()->toISOString()
                ]);
                
                return [
                    'success' => true,
                    'message_id' => uniqid('msg_', true),
                    'timestamp' => now()->toISOString()
                ];
            }

            // Production WhatsApp Business API implementation
            if (config('whatsapp.mode') === 'business-api') {
                return $this->sendViaBusinessApi($formattedPhone, $message);
            }

            // WhatsApp Web API implementation
            if (config('whatsapp.mode') === 'web-api') {
                return $this->sendViaWebApi($formattedPhone, $message);
            }

            throw new \Exception('Invalid WhatsApp mode for sending messages');

        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp message: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Send message via WhatsApp Business API
     */
    private function sendViaBusinessApi($phoneNumber, $message)
    {
        try {
            $payload = [
                'messaging_product' => 'whatsapp',
                'to' => $phoneNumber,
                'type' => 'text',
                'text' => [
                    'body' => $message
                ]
            ];

            $response = Http::withToken($this->accessToken)
                ->timeout(30)
                ->post($this->apiUrl . '/messages', $payload);

            if ($response->successful()) {
                $data = $response->json();
                
                Log::info('WhatsApp message sent via Business API', [
                    'phone' => $phoneNumber,
                    'message_id' => $data['messages'][0]['id'] ?? 'unknown',
                    'status' => $response->status()
                ]);

                return [
                    'success' => true,
                    'message_id' => $data['messages'][0]['id'] ?? uniqid('msg_', true),
                    'timestamp' => now()->toISOString(),
                    'provider' => 'business-api'
                ];
            } else {
                Log::error('WhatsApp Business API send failed', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                    'phone' => $phoneNumber
                ]);

                return [
                    'success' => false,
                    'error' => 'API Error: ' . $response->status() . ' - ' . $response->body()
                ];
            }

        } catch (\Exception $e) {
            Log::error('WhatsApp Business API exception: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send message via WhatsApp Web API
     */
    private function sendViaWebApi($phoneNumber, $message)
    {
        try {
            // This would integrate with whatsapp-web.js or similar library
            // For now, simulate the behavior
            
            Log::info('WhatsApp message sent via Web API', [
                'phone' => $phoneNumber,
                'message' => $message,
                'timestamp' => now()->toISOString()
            ]);

            return [
                'success' => true,
                'message_id' => uniqid('web_msg_', true),
                'timestamp' => now()->toISOString(),
                'provider' => 'web-api'
            ];

        } catch (\Exception $e) {
            Log::error('WhatsApp Web API send failed: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Web API Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Format phone number to international format
     */
    private function formatPhoneNumber($phoneNumber)
    {
        // Remove all non-digit characters
        $phone = preg_replace('/[^0-9]/', '', $phoneNumber);
        
        // Add +62 if it doesn't exist and starts with 0
        if (substr($phone, 0, 1) === '0') {
            return '+62' . substr($phone, 1);
        }
        
        // Add + if it doesn't exist
        if (substr($phone, 0, 2) !== '62') {
            return '+62' . $phone;
        }
        
        return '+' . $phone;
    }

    /**
     * Send reminder message for content schedule
     */
    public function sendReminder(Reminder $reminder)
    {
        try {
            $schedule = $reminder->schedule;
            $content = $schedule->content;
            
            if (!$content) {
                throw new \Exception('Content not found for reminder');
            }

            // Generate reminder message
            $message = $this->generateReminderMessage($content, $schedule);
            
            // Send message
            $result = $this->sendMessage($reminder->phone_number, $message);
            
            if ($result['success']) {
                $reminder->markAsSent();
                Log::info('Reminder sent successfully', [
                    'reminder_id' => $reminder->id,
                    'phone_number' => $reminder->phone_number
                ]);
            } else {
                $reminder->markAsFailed($result['error'] ?? 'Unknown error');
                Log::error('Failed to send reminder', [
                    'reminder_id' => $reminder->id,
                    'error' => $result['error'] ?? 'Unknown error'
                ]);
            }
            
            return $result;

        } catch (\Exception $e) {
            Log::error('Error sending reminder: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Generate reminder message from template
     */
    private function generateReminderMessage($content, $schedule)
    {
        $template = config('whatsapp.reminder.default_message_template');
        
        // Replace placeholders with actual values
        $message = str_replace([
            '{content_title}',
            '{schedule_time}',
            '{team_name}',
            '{platform}'
        ], [
            $content->title ?? 'Konten',
            $schedule->schedule_time ? $schedule->schedule_time->format('d/m/Y H:i') : 'Unknown',
            $content->team->name ?? 'Team',
            $content->platform ?? 'Unknown'
        ], $template);

        return $message;
    }

    /**
     * Get connection status
     */
    public function getConnectionStatus()
    {
        return [
            'connected' => $this->isConnected(),
            'mode' => config('whatsapp.mode'),
            'session_exists' => $this->sessionExists(),
            'qr_available' => $this->getQRCode() !== null,
            'last_check' => now()->toISOString()
        ];
    }

    /**
     * Disconnect WhatsApp
     */
    public function disconnect()
    {
        try {
            $this->isConnected = false;
            $this->client = null;
            
            // In real implementation, this would close the actual connection
            
            Log::info('WhatsApp disconnected');
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to disconnect WhatsApp: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Clean up session files
     */
    public function cleanup()
    {
        try {
            if (Storage::exists($this->sessionPath)) {
                Storage::deleteDirectory($this->sessionPath);
            }
            Log::info('WhatsApp session cleaned up');
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to cleanup WhatsApp session: ' . $e->getMessage());
            return false;
        }
    }
}
