<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class GeminiService
{
    protected $baseUrl = 'https://generativelanguage.googleapis.com/v1/models/gemini-1.5-pro:generateContent';
    protected $apiKey;
    protected $cacheDuration = 3600; // 1 jam cache untuk hasil yang sama

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key', env('GEMINI_API_KEY'));
        
        if (empty($this->apiKey)) {
            Log::error('❌ GEMINI API KEY NOT CONFIGURED!');
            throw new \Exception('Gemini API Key is not configured. Please add GEMINI_API_KEY to your .env file.');
        }
        
        $this->apiKey = trim($this->apiKey);
        Log::info('✅ Gemini Service Initialized with API Key: ' . substr($this->apiKey, 0, 10) . '...');
    }

    /**
     * Generate unique content based on user request
     */
    public function generateFromRequest(string $userRequest, string $platform = 'instagram', int $ideaCount = 3): array
    {
        Log::info("🚀 GENERATING {$ideaCount} UNIQUE content ideas for: {$userRequest}");
        
        // Validation
        if ($ideaCount < 1 || $ideaCount > 15) {
            throw new \Exception('❌ JUMLAH IDE TIDAK VALID! Harap masukkan angka antara 1-15.');
        }

        // Check cache first
        $cacheKey = md5("content_{$userRequest}_{$platform}_{$ideaCount}");
        if (Cache::has($cacheKey)) {
            Log::info('📦 Returning cached results');
            return Cache::get($cacheKey);
        }

        try {
            // Simulate realistic processing time
            $this->simulateRealisticLoading($ideaCount);
            
            // Generate truly unique content
            $results = $this->generateUniqueContentBatch($userRequest, $platform, $ideaCount);
            
            // Validate results
            $validatedResults = $this->validateAndEnhanceResults($results, $userRequest, $platform, $ideaCount);
            
            // Cache results
            Cache::put($cacheKey, $validatedResults, $this->cacheDuration);
            
            Log::info("✅ Successfully generated and cached {$ideaCount} unique content ideas");
            return $validatedResults;
            
        } catch (\Exception $e) {
            Log::error("❌ Content generation failed: " . $e->getMessage() . "\n" . $e->getTraceAsString());
            
            // Fallback to minimal unique generation
            Log::warning('⚠️ Using fallback generation method');
            $fallbackResults = $this->generateFallbackContent($userRequest, $platform, $ideaCount);
            
            if (!empty($fallbackResults)) {
                return $fallbackResults;
            }
            
            throw new \Exception('❌ Gagal generate konten. Silakan coba lagi dengan permintaan yang berbeda.');
        }
    }

    /**
     * Simulate realistic loading based on content count
     */
    private function simulateRealisticLoading(int $ideaCount)
    {
        $baseDelay = 1; // Minimum 1 second
        $extraDelay = $ideaCount * 0.8; // Additional delay based on count
        $randomDelay = rand(100, 1000) / 1000; // Random 0.1-1 second
        
        $totalDelay = $baseDelay + $extraDelay + $randomDelay;
        $totalDelay = min($totalDelay, 8); // Max 8 seconds
        
        Log::info("⏳ Simulating realistic loading: {$totalDelay} seconds for {$ideaCount} ideas");
        
        // Simulate progress for larger counts
        if ($ideaCount > 5) {
            $this->simulateProgressSteps($ideaCount, $totalDelay);
        } else {
            sleep($totalDelay);
        }
    }

    /**
     * Simulate progress steps for better UX
     */
    private function simulateProgressSteps(int $ideaCount, float $totalDelay)
    {
        $steps = [
            "🔍 Menganalisis keyword dan intent...",
            "🎯 Menentukan angle dan pendekatan unik...",
            "💡 Mengembangkan ide kreatif...",
            "📝 Menyusun konten yang engaging...",
            "✨ Menambahkan sentuhan kreatif...",
            "✅ Menyelesaikan {$ideaCount} konten unik..."
        ];
        
        $stepDelay = $totalDelay / count($steps);
        
        foreach ($steps as $step) {
            Log::info($step);
            usleep($stepDelay * 1000000); // Convert to microseconds
        }
    }

    /**
     * Generate unique content batch
     */
    private function generateUniqueContentBatch(string $userRequest, string $platform, int $ideaCount): array
    {
        $prompt = $this->buildUltimateContentPrompt($userRequest, $platform, $ideaCount);
        
        Log::info('📡 Calling Gemini API for truly unique content...');
        
        $response = Http::timeout(120)
            ->retry(3, 2000) // Retry 3 times with 2 second delay
            ->withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->post("{$this->baseUrl}?key={$this->apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.95,
                    'topK' => 50,
                    'topP' => 0.95,
                    'maxOutputTokens' => 8192,
                ],
                'safetySettings' => [
                    [
                        'category' => 'HARM_CATEGORY_HARASSMENT',
                        'threshold' => 'BLOCK_NONE'
                    ],
                    [
                        'category' => 'HARM_CATEGORY_HATE_SPEECH',
                        'threshold' => 'BLOCK_NONE'
                    ]
                ]
            ]);

        if ($response->failed()) {
            $errorDetails = $response->json();
            Log::error('❌ Gemini API Error: ' . json_encode($errorDetails));
            throw new \Exception('API request failed: ' . $response->status());
        }
        
        $data = $response->json();
        
        if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            throw new \Exception('Invalid API response format');
        }
        
        $responseText = $data['candidates'][0]['content']['parts'][0]['text'];
        
        Log::info('📝 Parsing AI response...');
        return $this->parseAndValidateResponse($responseText, $userRequest, $platform, $ideaCount);
    }

    /**
     * Build ultimate content prompt
     */
    private function buildUltimateContentPrompt(string $userRequest, string $platform, int $ideaCount): string
    {
        $currentDate = date('Y-m-d');
        $keyword = $this->extractMainKeyword($userRequest);
        $intent = $this->analyzeUserIntent($userRequest);
        $contentType = $this->determineContentType($userRequest);
        
        // Platform-specific guidelines
        $platformGuidelines = $this->getPlatformGuidelines($platform);
        
        // Generate random creative seed
        $creativeSeed = $this->generateCreativeSeed();
        
        return <<<EOT
# 🎯 CONTENT CREATION REQUEST
**Keyword:** {$userRequest}
**Platform:** {$platform}
**Number of Contents:** EXACTLY {$ideaCount}
**Date:** {$currentDate}
**Creative Seed:** {$creativeSeed}

## 🚫 STRICT PROHIBITIONS:
1. NO TEMPLATES - Each content must have completely different structure
2. NO GENERIC TITLES - Avoid "Tips 1", "Tutorial 2", etc.
3. NO REPETITIVE STRUCTURES - Each content must flow differently
4. NO AI-SOUNDING LANGUAGE - Use natural, conversational Indonesian
5. NO SHALLOW CONTENT - Must provide real value and depth

## ✅ REQUIREMENTS:
1. Each of the {$ideaCount} contents must be 100% unique in:
   - Title style and wording
   - Content structure and flow  
   - Examples and analogies used
   - Opening and closing sections
   - Level of depth and focus

2. Content must be READY-TO-USE:
   - Complete sentences and paragraphs
   - Specific examples and case studies
   - Actionable advice and steps
   - Engaging hooks and CTAs

3. Platform Optimization:
{$platformGuidelines}

## 🎨 CONTENT VARIATION FRAMEWORK:
For {$ideaCount} contents, use these different approaches:

### STRUCTURE VARIATIONS:
1. **Problem-Solution-Result** (For content 1)
2. **Step-by-Step Tutorial** (For content 2)  
3. **Case Study Analysis** (For content 3)
4. **Comparison Guide** (For content 4)
5. **Storytelling Journey** (For content 5)
6. **Q&A Format** (For content 6)
7. **Framework Explanation** (For content 7)
8. **Mindmap/Visual Guide** (For content 8)
9. **Behind the Scenes** (For content 9)
10. **Future Trends** (For content 10)
... and continue with unique structures for more contents

### TONE VARIATIONS:
- Content 1: Professional but friendly
- Content 2: Casual and conversational  
- Content 3: Story-driven and emotional
- Content 4: Data-driven and analytical
- Content 5: Humorous and engaging
- Content 6: Inspirational and motivational
- Content 7: Technical and detailed
- Content 8: Quick tips and hacks
- Content 9: Deep dive analysis
- Content 10: Beginner-friendly guide

### DEPTH LEVELS:
- Beginner: Basic concepts, simple language
- Intermediate: Practical applications, examples
- Advanced: Advanced techniques, optimizations
- Expert: Industry insights, advanced strategies

## 📝 CONTENT FORMAT SPECIFICATION:
For EACH of the {$ideaCount} contents, provide:

### 1. TITLE (MUST BE UNIQUE AND CREATIVE):
- Use power words and emotional triggers
- Include specific numbers or results
- Create curiosity or promise clear benefit
- Be platform-appropriate length

### 2. CONTENT BODY (COMPLETE AND READY-TO-USE):
- Opening hook (grab attention immediately)
- Main content with clear structure
- Specific examples and analogies
- Actionable steps or advice
- Closing with strong CTA

### 3. UNIQUE ELEMENTS (DIFFERENT FOR EACH):
- Unique analogy/metaphor
- Specific case study or example
- Personal story or experience
- Surprising statistic or fact
- Industry insight or secret

## 🎯 USER'S EXPECTED FORMAT (BASED ON EXAMPLE):
User provided example for "tutorial laravel dari dasar":
- Engaging opening: "Wah, pilihan yang tepat!"
- Detailed roadmap with specific steps
- Clear explanations with analogies
- Practical tips and demos mentioned
- Ready-to-use content format

## 📊 OUTPUT FORMAT STRICTLY:
Return ONLY a valid JSON array with EXACTLY {$ideaCount} objects:

```json
[
  {
    "title": "Creative and specific title for content 1",
    "content": "Complete content ready to publish. Include:\n- Engaging opening\n- Clear structure\n- Specific examples\n- Actionable advice\n- Strong closing\nMake it 100% unique in structure and content.",
    "content_type": "educational/tutorial/tips/review/inspirational",
    "structure": "problem_solution/step_by_step/case_study/comparison/storytelling",
    "tone": "professional/casual/storytelling/technical",
    "difficulty": "beginner/intermediate/advanced",
    "unique_elements": ["element 1", "element 2", "element 3"],
    "estimated_reading_time": "X minutes",
    "key_takeaways": ["takeaway 1", "takeaway 2", "takeaway 3"]
  },
  {
    "title": "Completely different title for content 2",
    "content": "Content with DIFFERENT structure, examples, and flow from content 1.",
    // ... other fields with DIFFERENT values
  }
  // Continue for all {$ideaCount} contents
]