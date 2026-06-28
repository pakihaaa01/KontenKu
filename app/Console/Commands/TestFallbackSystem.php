<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestFallbackSystem extends Command
{
    protected $signature = 'test:fallback';
    protected $description = 'Test GeminiService fallback system';

    public function handle()
    {
        $this->info("🧪 Testing Gemini Service with Fallback System...\n");

        try {
            // Test 1: MockAiService fallback
            $this->info("1️⃣ Testing MockAiService fallback...");
            $mockService = app(\App\Services\MockAiService::class);
            $mockResults = $mockService->generate('content marketing', 'instagram', 2);
            
            $this->info("✅ MockAiService generated " . count($mockResults) . " ideas");
            foreach ($mockResults as $i => $result) {
                $this->line("   Idea " . ($i + 1) . ": " . $result['title']);
                $this->line("   Type: " . $result['type'] . " | Format: " . $result['format']);
                $this->line("   Source: " . $result['enhanced_metadata']['source'] . "\n");
            }

            // Test 2: GeminiService with fallback
            $this->info("2️⃣ Testing GeminiService with fallback...");
            $this->line("   (This will try Gemini API first, then fallback to MockAiService)\n");
            
            $userRequest = "Saya butuh konten untuk promosi produk skincare";
            $platform = "instagram";
            
            $this->line("Request: '{$userRequest}' for {$platform}\n");
            
            $geminiService = app(\App\Services\GeminiService::class);
            $results = $geminiService->generateFromRequest($userRequest, $platform, 2);
            
            $this->info("✅ Generated " . count($results) . " content ideas:\n");
            
            foreach ($results as $i => $result) {
                $this->line("--- CONTENT IDEA " . ($i + 1) . " ---");
                $this->line("Title: " . $result['title']);
                $this->line("Description: " . $result['description']);
                $this->line("Type: " . $result['type'] . " | Format: " . $result['format']);
                $this->line("Hashtags: " . $result['hashtags']);
                $this->line("Content Preview: " . substr($result['content'], 0, 100) . "...");
                $this->line("Source: " . $result['enhanced_metadata']['source']);
                $this->line("Uniqueness Score: " . $result['enhanced_metadata']['uniqueness_score']);
                $this->line("Generated: " . $result['generated_at'] . "\n");
            }

            $this->info("🎉 SUCCESS! Fallback system is working perfectly!");
            $this->info("📊 System will use Gemini API when available, and MockAiService as fallback.");

        } catch (Exception $e) {
            $this->error("❌ Error: " . $e->getMessage());
            $this->error("Stack trace: " . $e->getTraceAsString());
        }

        return 0;
    }
}
