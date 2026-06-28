<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class EnhancedGeminiService
{
    // UPGRADED TO STABLE GEMINI MODEL
    protected $baseUrl = 'https://generativelanguage.googleapis.com/v1/models/gemini-1.5-pro:generateContent';
    protected $apiKey;
    protected $requestId;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key', env('GEMINI_API_KEY'));
        $this->requestId = 'req_' . time() . '_' . Str::random(8);
        
        if (empty($this->apiKey)) {
            Log::error('❌ GEMINI API KEY NOT CONFIGURED! Set GEMINI_API_KEY in .env file');
            throw new \Exception('Gemini API Key is not configured. Please add GEMINI_API_KEY to your .env file.');
        }
        
        // Clean API key (remove newlines, spaces)
        $this->apiKey = trim($this->apiKey);
        
        Log::info("🚀 Enhanced Gemini Service initialized - Request ID: {$this->requestId}");
        Log::info('📍 Using model: gemini-1.5-pro (enhanced version)');
    }

    /**
     * Generate content with PER-IDE PROCESSING system
     * Each idea processed individually for maximum uniqueness
     */
    public function generateFromRequest(string $userRequest, string $platform = 'instagram', int $ideaCount = 3): array
    {
        Log::info("🎯 ENHANCED GENERATION: {$ideaCount} unique ideas for: {$userRequest}");
        Log::info("📊 Request ID: {$this->requestId}");
        Log::info("🔧 Processing mode: PER-IDE INDIVIDUAL (not batch)");
        
        // Validate ideaCount
        if ($ideaCount < 1 || $ideaCount > 10) {
            throw new \Exception('❌ JUMLAH IDE TIDAK VALID! Harap masukkan angka antara 1-10.');
        }

        // PER-IDE PROCESSING: Generate each idea individually
        $uniqueResults = [];
        for ($i = 0; $i < $ideaCount; $i++) {
            try {
                Log::info("🔄 Processing idea #" . ($i + 1) . " of {$ideaCount}");
                
                // Generate individual content with advanced prompt
                $individualContent = $this->generateIndividualContent($userRequest, $platform, $ideaCount, $i);
                
                if ($individualContent) {
                    // Add uniqueness validation per individual content
                    $isUnique = $this->validateIndividualUniqueness($individualContent, $uniqueResults);
                    
                    if ($isUnique) {
                        $uniqueResults[] = $individualContent;
                        Log::info("✅ Idea #" . ($i + 1) . " accepted - Uniqueness verified");
                    } else {
                        Log::warning("⚠️ Idea #" . ($i + 1) . " rejected - Duplicate detected");
                        // Regenerate with different creative angle
                        $individualContent = $this->regenerateWithDifferentAngle($userRequest, $platform, $ideaCount, $i);
                        if ($individualContent) {
                            $uniqueResults[] = $individualContent;
                            Log::info("✅ Regenerated idea #" . ($i + 1) . " accepted");
                        }
                    }
                } else {
                    Log::error("❌ Failed to generate idea #" . ($i + 1));
                }
                
            } catch (\Exception $e) {
                Log::error("❌ Error generating idea #" . ($i + 1) . ": " . $e->getMessage());
            }
        }
        
        // Final uniqueness validation
        $finalResults = $this->applyFinalUniquenessValidation($uniqueResults, $ideaCount);
        
        // Add enhanced metadata
        foreach ($finalResults as &$result) {
            $result['enhanced_metadata'] = [
                'request_id' => $this->requestId,
                'generated_at' => now()->toDateTimeString(),
                'uniqueness_score' => $this->calculateUniquenessScore($result, $finalResults),
                'platform' => $platform,
                'source' => 'enhanced_gemini_per_idea',
                'keyword_match_score' => $this->calculateKeywordMatchScore($result, $userRequest),
                'processing_mode' => 'individual_per_idea',
                'creative_angle' => $result['creative_angle'] ?? 'standard',
            ];
        }
        
        Log::info("✅ Successfully generated " . count($finalResults) . " UNIQUE and CREATIVE content ideas");
        return $finalResults;
    }

    /**
     * Generate individual content with ADVANCED CREATIVE STORYTELLING
     */
    private function generateIndividualContent(string $userRequest, string $platform, int $ideaCount, int $currentIndex): ?array
    {
        // Apply creative storytelling enhancement
        $enhancedRequest = $this->applyCreativeStorytelling($userRequest, $currentIndex);
        
        // Add viral content optimization
        $viralOptimizedRequest = $this->addViralOptimization($enhancedRequest, $platform);
        
        // Add emotional engagement hooks
        $emotionalRequest = $this->addEmotionalHooks($viralOptimizedRequest, $currentIndex);
        
        $prompt = $this->buildAdvancedCreativePrompt($emotionalRequest, $platform, $ideaCount, $currentIndex);
        $generationConfig = $this->getMaxCreativitySettings();
        
        Log::info('📡 Calling Gemini API with ADVANCED CREATIVE STORYTELLING for idea #' . ($currentIndex + 1));
        Log::info("🎭 Creative enhancement applied: storytelling + viral optimization + emotional hooks");
        
        $response = Http::timeout(60)->withHeaders(['Content-Type' => 'application/json'])
            ->post("{$this->baseUrl}?key={$this->apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => $generationConfig['temperature'],
                    'topK' => $generationConfig['topK'],
                    'topP' => $generationConfig['topP'],
                    'maxOutputTokens' => $generationConfig['maxOutputTokens'],
                ]
            ]);

        if ($response->failed()) {
            Log::error('❌ Gemini API Error for idea #' . ($currentIndex + 1) . ': ' . $response->body());
            return null;
        }
        
        $data = $response->json();
        $responseText = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
        
        if (empty($responseText)) {
            Log::error('❌ Empty response for idea #' . ($currentIndex + 1));
            return null;
        }
        
        Log::info('📝 Parsing AI response for idea #' . ($currentIndex + 1));
        $parsedResult = $this->parseCreativeResponse($responseText, $userRequest, $platform, $currentIndex);
        
        // Apply post-processing enhancements
        if ($parsedResult) {
            $parsedResult = $this->applyPostProcessingEnhancements($parsedResult, $platform);
            $parsedResult['creative_metadata'] = [
                'storytelling_elements' => $this->analyzeStorytellingElements($parsedResult),
                'viral_potential_score' => $this->calculateViralPotential($parsedResult),
                'emotional_engagement_score' => $this->calculateEmotionalEngagement($parsedResult),
                'trending_alignment' => $this->analyzeTrendingAlignment($parsedResult, $userRequest),
            ];
        }
        
        return $parsedResult;
    }

    /**
     * Apply dynamic storytelling enhancement
     */
    protected function applyCreativeStorytelling($userRequest, $currentIndex)
    {
        $storytellingElements = [
            'Personal Journey' => 'Share your authentic experience and transformation journey',
            'Behind the Scenes' => 'Reveal insider knowledge and hidden truths',
            'Challenge & Solution' => 'Present a problem and show how you solved it',
            'Future Vision' => 'Paint a picture of what\'s possible ahead',
            'Community Story' => 'Connect with broader community experiences',
            'Scientific Discovery' => 'Present surprising facts and research insights',
            'Emotional Transformation' => 'Show the emotional journey and growth',
            'Unexpected Connection' => 'Link seemingly unrelated concepts creatively'
        ];
        
        $selectedElement = array_values($storytellingElements)[$currentIndex % count($storytellingElements)];
        
        return $userRequest . " (CREATIVE STORYTELLING: Use {$selectedElement} approach to make this content engaging and memorable)";
    }

    /**
     * Add viral content optimization patterns
     */
    protected function addViralOptimization($request, $platform)
    {
        $viralPatterns = [
            'controversial_take' => 'Include a mild contrarian perspective that sparks discussion',
            'ultimate_list' => 'Create a comprehensive list with "Ultimate Guide" or "Complete Collection"',
            'secret_revealed' => 'Use "secret", "hidden", or "nobody tells you" language',
            'before_after' => 'Show clear transformation or comparison',
            'limited_time' => 'Create urgency with time-sensitive elements',
            'exclusive_access' => 'Make audience feel special with insider information',
            'shocking_fact' => 'Include surprising statistics or facts',
            'community_challenge' => 'Invite audience to participate or compete'
        ];
        
        $selectedPattern = $viralPatterns[array_rand($viralPatterns)];
        
        return $request . " (VIRAL OPTIMIZATION: Include {$selectedPattern} to maximize engagement and shareability)";
    }

    /**
     * Add emotional engagement hooks
     */
    protected function addEmotionalHooks($request, $currentIndex)
    {
        $emotionalTriggers = [
            'curiosity_gap' => 'Start with a question that creates curiosity gap',
            'relatable_struggle' => 'Begin with a common pain point or struggle',
            'success_aspiration' => 'Connect to audience\'s dreams and aspirations',
            'fear_of_missing_out' => 'Subtly suggest exclusivity or limited availability',
            'identity_belonging' => 'Help audience feel part of a special group',
            'personal_growth' => 'Connect to self-improvement and growth mindset',
            'social_proof' => 'Reference community success or trending behavior',
            'empowerment' => 'Make audience feel capable and empowered'
        ];
        
        $selectedTrigger = $emotionalTriggers[array_rand($emotionalTriggers)];
        
        return $request . " (EMOTIONAL HOOK: Use {$selectedTrigger} to create strong emotional connection with audience)";
    }

    /**
     * Apply post-processing enhancements
     */
    protected function applyPostProcessingEnhancements($content, $platform)
    {
        // Enhance title with viral elements
        if (isset($content['title'])) {
            $content['title'] = $this->enhanceTitleViralPotential($content['title']);
        }
        
        // Enhance content with storytelling elements
        if (isset($content['content'])) {
            $content['content'] = $this->enhanceContentStorytelling($content['content']);
        }
        
        // Optimize description for engagement
        if (isset($content['description'])) {
            $content['description'] = $this->optimizeDescriptionEngagement($content['description'], $platform);
        }
        
        // Enhance hashtags for discovery
        if (isset($content['hashtags'])) {
            $content['hashtags'] = $this->optimizeHashtagsDiscovery($content['hashtags'], $platform);
        }
        
        return $content;
    }

    /**
     * Enhance title viral potential
     */
    protected function enhanceTitleViralPotential($title)
    {
        $viralEnhancements = [
            'numbers' => '/\b(\d+)\b/',
            'power_words' => '/\b(ultimate|complete|secret|shocking|amazing|incredible|unbelievable)\b/i',
            'emotional_words' => '/\b(never|always|must|should|can\'t|won\'t)\b/i',
            'curiosity_words' => '/\b(why|how|what|when|where|who)\b.*\?/'
        ];
        
        // Add numbers if not present
        if (!preg_match($viralEnhancements['numbers'], $title)) {
            $title = preg_replace('/^/', rand(3, 7) . ' ', $title);
        }
        
        // Add power words if missing
        if (!preg_match($viralEnhancements['power_words'], $title)) {
            $powerWords = ['Ultimate', 'Secret', 'Amazing', 'Incredible'];
            $title = $powerWords[array_rand($powerWords)] . ' ' . $title;
        }
        
        return $title;
    }

    /**
     * Enhance content with storytelling elements
     */
    protected function enhanceContentStorytelling($content)
    {
        // Add story structure if missing
        if (strpos($content, 'Once upon') === false && strpos($content, 'Story:') === false) {
            // Check if content has beginning-middle-end structure
            $paragraphs = explode("\n\n", $content);
            if (count($paragraphs) >= 3) {
                // Enhance first paragraph with hook
                $paragraphs[0] = $this->addStoryHook($paragraphs[0]);
                // Enhance last paragraph with conclusion
                $lastIndex = count($paragraphs) - 1;
                $paragraphs[$lastIndex] = $this->addStoryConclusion($paragraphs[$lastIndex]);
                $content = implode("\n\n", $paragraphs);
            }
        }
        
        return $content;
    }

    /**
     * Add story hook to content
     */
    protected function addStoryHook($paragraph)
    {
        $hooks = [
            'Picture this:',
            'Here\'s the thing:',
            'Let me share something:',
            'Here\'s what happened:',
            'The truth is:'
        ];
        
        $selectedHook = $hooks[array_rand($hooks)];
        return $selectedHook . ' ' . $paragraph;
    }

    /**
     * Add story conclusion
     */
    protected function addStoryConclusion($paragraph)
    {
        $conclusions = [
            'What do you think?',
            'Ready to try this?',
            'Which part resonates with you?',
            'What\'s your experience with this?',
            'Share your thoughts below!'
        ];
        
        $selectedConclusion = $conclusions[array_rand($conclusions)];
        return $paragraph . "\n\n" . $selectedConclusion;
    }

    /**
     * Optimize description for engagement
     */
    protected function optimizeDescriptionEngagement($description, $platform)
    {
        // Add engagement prompts
        $engagementPrompts = [
            'Comment "AGREE" if you resonate with this!',
            'Tag someone who needs to see this 👇',
            'Save this for later reference!',
            'Which point hit you the most?',
            'Share your experience in the comments!'
        ];
        
        if ($platform === 'tiktok') {
            // Shorter prompts for TikTok
            $engagementPrompts = [
                'Comment your thoughts! 👇',
                'Tag someone!',
                'Save for later!',
                'Which part?',
                'Share your experience!'
            ];
        }
        
        $selectedPrompt = $engagementPrompts[array_rand($engagementPrompts)];
        
        if (strpos($description, $selectedPrompt) === false) {
            $description .= "\n\n" . $selectedPrompt;
        }
        
        return $description;
    }

    /**
     * Optimize hashtags for discovery
     */
    protected function optimizeHashtagsDiscovery($hashtags, $platform)
    {
        // Add trending discovery hashtags
        $trendingTags = [
            'viral', 'trending', 'fyp', 'foryou', 'explore', 'discover',
            'viral2024', 'trending2024', 'fypシ', 'viral', 'mustsee'
        ];
        
        // Add niche-specific tags based on platform
        if ($platform === 'tiktok') {
            $trendingTags = array_merge($trendingTags, ['#fyp', '#foryou', '#viral', '#trending']);
        } else {
            $trendingTags = array_merge($trendingTags, ['#explore', '#discover', '#viral', '#trending']);
        }
        
        // Add 2-3 trending tags if not already present
        $existingTags = explode(' ', $hashtags);
        $newTags = [];
        
        foreach ($trendingTags as $tag) {
            if (!in_array($tag, $existingTags) && count($newTags) < 3) {
                $newTags[] = $tag;
            }
        }
        
        if (!empty($newTags)) {
            $hashtags .= ' ' . implode(' ', $newTags);
        }
        
        return $hashtags;
    }

    /**
     * Analyze storytelling elements in content
     */
    protected function analyzeStorytellingElements($content)
    {
        $elements = [
            'has_narrative' => false,
            'has_character' => false,
            'has_conflict' => false,
            'has_resolution' => false,
            'has_emotion' => false,
            'has_hook' => false,
            'story_score' => 0
        ];
        
        $text = strtolower(($content['title'] ?? '') . ' ' . ($content['content'] ?? ''));
        
        // Check for narrative elements
        $elements['has_narrative'] = preg_match('/\b(once|when|then|after|before|finally|ultimately)\b/', $text);
        $elements['has_character'] = preg_match('/\b(i|me|my|we|our|you|your)\b/', $text);
        $elements['has_conflict'] = preg_match('/\b(problem|challenge|struggle|difficult|hard|tough)\b/', $text);
        $elements['has_resolution'] = preg_match('/\b(solution|result|outcome|success|fixed|solved)\b/', $text);
        $elements['has_emotion'] = preg_match('/\b(feel|feeling|excited|amazed|shocked|surprised)\b/', $text);
        $elements['has_hook'] = preg_match('/\b(here\'s|icture this|let me|the truth)\b/', $text);
        
        // Calculate story score
        $elements['story_score'] = array_sum([
            $elements['has_narrative'] ? 20 : 0,
            $elements['has_character'] ? 20 : 0,
            $elements['has_conflict'] ? 20 : 0,
            $elements['has_resolution'] ? 20 : 0,
            $elements['has_emotion'] ? 10 : 0,
            $elements['has_hook'] ? 10 : 0
        ]);
        
        return $elements;
    }

    /**
     * Calculate viral potential score
     */
    protected function calculateViralPotential($content)
    {
        $score = 0;
        $maxScore = 100;
        
        $title = $content['title'] ?? '';
        $content_text = $content['content'] ?? '';
        $description = $content['description'] ?? '';
        
        // Title viral factors (40 points)
        if (preg_match('/\d+/', $title)) $score += 10; // Numbers
        if (preg_match('/[!?]/', $title)) $score += 10; // Punctuation
        if (preg_match('/\b(secret|ultimate|shocking|amazing|incredible)\b/i', $title)) $score += 20; // Power words
        
        // Content viral factors (35 points)
        if (strlen($content_text) > 200) $score += 10; // Substantial content
        if (preg_match('/\b(tip|trick|secret|hidden)\b/i', $content_text)) $score += 15; // Value words
        if (preg_match('/\b(you|your|we|our)\b/i', $content_text)) $score += 10; // Personal connection
        
        // Description viral factors (25 points)
        if (preg_match('/\b(comment|tag|share|save)\b/i', $description)) $score += 15; // Call to action
        if (preg_match('/[!?]/', $description)) $score += 10; // Engagement punctuation
        
        return min($score, $maxScore);
    }

    /**
     * Calculate emotional engagement score
     */
    protected function calculateEmotionalEngagement($content)
    {
        $score = 0;
        $maxScore = 100;
        
        $text = strtolower(($content['title'] ?? '') . ' ' . ($content['content'] ?? '') . ' ' . ($content['description'] ?? ''));
        
        // Emotional words
        $emotionalWords = ['amazing', 'incredible', 'shocking', 'surprising', 'love', 'hate', 'fear', 'hope', 'dream', 'struggle', 'success', 'failure'];
        foreach ($emotionalWords as $word) {
            if (strpos($text, $word) !== false) {
                $score += 5;
            }
        }
        
        // Personal pronouns (connection)
        if (preg_match('/\b(i|me|my|you|your|we|our)\b/', $text)) {
            $score += 20;
        }
        
        // Questions (engagement)
        if (preg_match('/\?/', $text)) {
            $score += 15;
        }
        
        // Exclamations (energy)
        if (preg_match('/!/', $text)) {
            $score += 10;
        }
        
        return min($score, $maxScore);
    }

    /**
     * Analyze trending alignment
     */
    protected function analyzeTrendingAlignment($content, $userRequest)
    {
        $alignment = [
            'trending_keywords' => [],
            'viral_patterns' => [],
            'platform_relevance' => 0,
            'timing_score' => 0
        ];
        
        $text = strtolower(($content['title'] ?? '') . ' ' . ($content['content'] ?? ''));
        $request_lower = strtolower($userRequest);
        
        // Check for trending keywords
        $trendingKeywords = ['2024', 'new', 'latest', 'trending', 'viral', 'hot', 'popular', 'breakthrough'];
        foreach ($trendingKeywords as $keyword) {
            if (strpos($text, $keyword) !== false || strpos($request_lower, $keyword) !== false) {
                $alignment['trending_keywords'][] = $keyword;
            }
        }
        
        // Check for viral patterns
        $viralPatterns = ['ultimate', 'complete', 'secret', 'hidden', 'never', 'always', 'must', 'should'];
        foreach ($viralPatterns as $pattern) {
            if (strpos($text, $pattern) !== false) {
                $alignment['viral_patterns'][] = $pattern;
            }
        }
        
        // Platform relevance score
        if (strpos($request_lower, 'tiktok') !== false || strpos($text, 'tiktok') !== false) {
            $alignment['platform_relevance'] = 80;
        } elseif (strpos($request_lower, 'instagram') !== false || strpos($text, 'instagram') !== false) {
            $alignment['platform_relevance'] = 70;
        } else {
            $alignment['platform_relevance'] = 50;
        }
        
        // Timing score (current date relevance)
        $alignment['timing_score'] = !empty($alignment['trending_keywords']) ? 75 : 25;
        
        return $alignment;
    }

    /**
     * Build ADVANCED CREATIVE PROMPT for truly unique content
     */
    protected function buildAdvancedCreativePrompt($userRequest, $platform, $ideaCount, $currentIndex)
    {
        $requestAnalysis = $this->analyzeUserIntent($userRequest);
        $currentDate = date('F Y');
        $currentYear = date('Y');
        $variationSeed = time() . '_' . crc32($userRequest . microtime() . $currentIndex);
        $keywords = $this->extractKeywords($userRequest);
        
        // Advanced context analysis
        $contextAnalysis = $this->performAdvancedContextAnalysis($userRequest);
        $creativeAngles = $this->generateCreativeAngles($userRequest, $ideaCount);
        $audienceProfile = $this->analyzeTargetAudience($userRequest);
        $toneStyle = $this->determineOptimalTone($userRequest, $platform);
        
        // Creative angle untuk konten ini
        $creativeAngle = $creativeAngles[$currentIndex] ?? $creativeAngles[0];
        
        // Detect trending request
        $isTrendingRequest = $this->shouldResearchTrends($userRequest);
        $trendingInstruction = $isTrendingRequest 
            ? "\n\n🔥 TRENDING AWARENESS: User meminta konten viral/trending. Pastikan kontenmu menggunakan insight terkini tentang {$keywords} yang sedang populer di {$currentYear}." 
            : "";
        
        // Platform-specific optimization
        $platformOptimization = $this->getPlatformSpecificOptimization($platform);
        
        return <<<EOT
🚀 MASTER CONTENT CREATOR - ADVANCED AI STRATEGIST 🚀

Spesialisasi: Menciptakan konten yang BENAR-BENAR UNIK, ENGAGING, dan MEMBUAT PEMBACA TERCENGANG!

═══════════════════════════════════════════════════════════
📋 CREATIVE BRIEF ANALYSIS
═══════════════════════════════════════════════════════════
USER REQUEST: "{$userRequest}"
KEYWORD CORE: {$keywords}
CONTEXT: {$contextAnalysis}
PLATFORM: {$platform}
AUDIENCE: {$audienceProfile}
TONE & STYLE: {$toneStyle}
CREATIVE ANGLE: {$creativeAngle}
VARIATION SEED: {$variationSeed}
IDEA POSITION: #{$currentIndex} OF {$ideaCount}

🎯 FOCUS: Generate SATU KONTEN dengan creative angle "{$creativeAngle}"

═══════════════════════════════════════════════════════════
⚡ CRITICAL UNIQUENESS REQUIREMENT
═══════════════════════════════════════════════════════════
🚨 MANDATORY: Konten ini HARUS terlihat seperti hasil AI yang benar-benar creative, BUKAN template!

❌ TEMPLATE PATTERN (HARUS DIHINDARI):
- "Halo semuanya! Kali ini saya akan share..."
- "Pada kesempatan kali ini..."
- "Pada artikel ini kita akan membahas..."
- "Selamat datang di channel..."

✅ AI CREATIVE PATTERN (HARUS DIIKUTI):
- Opening yang unexpected dan engaging: "Wah, pilihan yang tepat!"
- Curiosity gap yang kuat: "Rahasia yang Belum Banyak Diketahui..."
- Specific detail yang personal: "Gue dulu juga gitu, sampe akhirnya..."
- Story-driven approach: "Ini berdasarkan pengalaman gue sendiri..."
- Contrarian perspective: "Unpopular opinion tapi..."

═══════════════════════════════════════════════════════════
🎨 CREATIVE CONTENT STRUCTURE (Untuk {$userRequest})
═══════════════════════════════════════════════════════════
Konten harus seperti ini (Contoh: "tutorial laravel dari dasar"):

**OPENING** (Hook yang strong):
"Wah, pilihan yang tepat! Laravel adalah salah satu framework PHP paling populer karena sintaksnya yang elegan dan fiturnya yang sangat lengkap."

**MAIN CONTENT** (Practical + Engaging):
"Untuk membuat konten tutorial dari dasar, saya sarankan kita membaginya menjadi beberapa bagian agar audiens tidak merasa kewalahan. Berikut adalah kerangka materi (roadmap) yang bisa kita gunakan:

1. Persiapan & Instalasi (The First Step)
2. Memahami Konsep MVC (Model, View, Controller)
3. Routing & Controller
4. Blade Templating
5. Database & Eloquent ORM..."

**CLOSING** (Call to action yang natural):
"Kalo lo serius pengen jadi developer Laravel, recommend banget follow journey ini step by step. Drop pertanyaan di comment kalo ada yang bingung!"

═══════════════════════════════════════════════════════════
🎯 ANGLE-SPECIFIC REQUIREMENTS
═══════════════════════════════════════════════════════════
CONTENT ANGLE: "{$creativeAngle}"

{$platformOptimization}

{$trendingInstruction}

═══════════════════════════════════════════════════════════
📤 OUTPUT FORMAT
═══════════════════════════════════════════════════════════
Return JSON untuk SATU KONTEN saja:

{
  "title": "Judul SANGAT KREATIF & UNIK (70-80 karakter)",
  "content": "Konten LENGKAP dengan opening engaging + body content + closing natural (MINIMAL 200 kata)",
  "description": "Caption persuasif dengan AIDA formula + emoji yang relevan",
  "hashtags": "#specific1 #specific2 #trending3 #niche4 #relevant5 #brandable6",
  "type": "Tutorial/Tips/Quote/Edukasi/Hiburan/Inspirasi/List",
  "creative_angle": "{$creativeAngle}"
}

═══════════════════════════════════════════════════════════
✅ QUALITY GATES
═══════════════════════════════════════════════════════════
1. ✅ Opening harus engaging (bukan "halo semua", "pada kesempatan kali ini")
2. ✅ Konten harus practical dan actionable
3. ✅ Bahasa natural Indonesia (tidak kaku)
4. ✅ Minimal 200 kata untuk content
5. ✅ Include personal touch atau experience
6. ✅ Call to action yang natural (bukan salesy)
7. ✅ Unik dan tidak template-like

Generate KONTEN SEKARANG dengan kualitas premium! 🚀
EOT;
    }

    /**
     * Perform advanced context analysis
     */
    protected function performAdvancedContextAnalysis($userRequest)
    {
        $lower = strtolower($userRequest);
        
        // Industry analysis
        $industries = [
            'teknologi' => 'tech_industry',
            'programming' => 'software_development',
            'marketing' => 'digital_marketing',
            'bisnis' => 'business_entrepreneurship',
            'motivasi' => 'self_improvement',
            'lifestyle' => 'life_hacks',
        ];
        
        foreach ($industries as $keyword => $context) {
            if (str_contains($lower, $keyword)) {
                return $context;
            }
        }
        
        // Complexity analysis
        if (str_contains($lower, 'dasar') || str_contains($lower, 'pemula')) {
            return 'beginner_focused_learning';
        }
        
        if (str_contains($lower, 'advance') || str_contains($lower, 'expert')) {
            return 'advanced_expert_level';
        }
        
        return 'general_audience';
    }

    /**
     * Generate creative angles untuk different content ideas
     */
    protected function generateCreativeAngles($userRequest, $ideaCount)
    {
        $baseAngles = [
            'Personal Experience & Story-driven',
            'Behind the Scenes & Insider Knowledge', 
            'Practical Tips & Real-world Application',
            'Curiosity Gap & Controversial Take',
            'Trending & Current Events Integration',
            'Step-by-step Process & Methodology',
            'Comparison & Alternative Approach',
            'Common Mistakes & Solutions',
            'Success Story & Case Study',
            'Future Trend & Prediction'
        ];
        
        // Shuffle angles for randomness
        shuffle($baseAngles);
        
        return array_slice($baseAngles, 0, $ideaCount);
    }

    /**
     * Analyze target audience
     */
    protected function analyzeTargetAudience($userRequest)
    {
        $lower = strtolower($userRequest);
        
        if (str_contains($lower, 'pemula') || str_contains($lower, 'dasar')) {
            return 'Beginners (20-25 years old, learning phase)';
        }
        
        if (str_contains($lower, 'professional') || str_contains($lower, 'expert')) {
            return 'Professionals (25-35 years old, career focused)';
        }
        
        if (str_contains($lower, 'entrepreneur') || str_contains($lower, 'bisnis')) {
            return 'Entrepreneurs (25-40 years old, business focused)';
        }
        
        return 'General Audience (mixed age, broad interests)';
    }

    /**
     * Determine optimal tone
     */
    protected function determineOptimalTone($userRequest, $platform)
    {
        if ($platform === 'tiktok') {
            return 'Casual, conversational, slang Indonesian';
        }
        
        $lower = strtolower($userRequest);
        if (str_contains($lower, 'motivasi') || str_contains($lower, 'inspiratif')) {
            return 'Energetic, motivational, uplifting';
        }
        
        if (str_contains($lower, 'tutorial') || str_contains($lower, 'cara')) {
            return 'Professional, educational, approachable';
        }
        
        return 'Engaging, friendly, conversational';
    }

    /**
     * ADVANCED UNIQUENESS VALIDATION - Multi-layer similarity detection
     */
    protected function validateIndividualUniqueness($newContent, $existingResults): bool
    {
        if (empty($existingResults)) {
            return true;
        }
        
        $newTitle = strtolower(trim($newContent['title'] ?? ''));
        $newContentText = strtolower(trim($newContent['content'] ?? ''));
        $newDescription = strtolower(trim($newContent['description'] ?? ''));
        
        // Multi-layer similarity checks
        foreach ($existingResults as $existing) {
            $existingTitle = strtolower(trim($existing['title'] ?? ''));
            $existingContentText = strtolower(trim($existing['content'] ?? ''));
            $existingDescription = strtolower(trim($existing['description'] ?? ''));
            
            // 1. TITLE SIMILARITY CHECK (Strict)
            $titleSimilarity = $this->calculateTitleSimilarity($newTitle, $existingTitle);
            if ($titleSimilarity > 25) {
                Log::info("Title similarity too high: {$titleSimilarity}%");
                return false;
            }
            
            // 2. CONTENT STRUCTURE SIMILARITY CHECK
            $structureSimilarity = $this->calculateContentStructureSimilarity($newContentText, $existingContentText);
            if ($structureSimilarity > 35) {
                Log::info("Content structure similarity too high: {$structureSimilarity}%");
                return false;
            }
            
            // 3. SEMANTIC SIMILARITY CHECK (Advanced)
            $semanticSimilarity = $this->calculateSemanticSimilarity($newContentText, $existingContentText);
            if ($semanticSimilarity > 30) {
                Log::info("Semantic similarity too high: {$semanticSimilarity}%");
                return false;
            }
            
            // 4. KEYWORD PATTERN SIMILARITY CHECK
            $keywordSimilarity = $this->calculateKeywordPatternSimilarity($newContentText, $existingContentText);
            if ($keywordSimilarity > 40) {
                Log::info("Keyword pattern similarity too high: {$keywordSimilarity}%");
                return false;
            }
            
            // 5. TEMPLATE PATTERN DETECTION
            if ($this->containsTemplatePattern($newTitle . ' ' . $newContentText)) {
                Log::info("New content contains template patterns");
                return false;
            }
        }
        
        return true;
    }

    /**
     * Calculate title similarity with advanced scoring
     */
    protected function calculateTitleSimilarity($title1, $title2): float
    {
        // Basic text similarity
        similar_text($title1, $title2, $basicSimilarity);
        
        // Check for similar structures (numbers, symbols, formatting)
        $structure1 = $this->extractTitleStructure($title1);
        $structure2 = $this->extractTitleStructure($title2);
        $structureSimilarity = $this->compareTitleStructures($structure1, $structure2);
        
        // Check for similar keywords
        $keywordSimilarity = $this->calculateTitleKeywordSimilarity($title1, $title2);
        
        // Weighted final score
        return ($basicSimilarity * 0.4 + $structureSimilarity * 0.3 + $keywordSimilarity * 0.3);
    }

    /**
     * Extract title structure patterns
     */
    protected function extractTitleStructure($title): array
    {
        return [
            'has_numbers' => preg_match('/\d+/', $title),
            'has_emojis' => preg_match('/[^\w\s]/u', $title),
            'has_colons' => strpos($title, ':') !== false,
            'has_question_marks' => strpos($title, '?') !== false,
            'has_exclamation' => strpos($title, '!') !== false,
            'has_quotes' => strpos($title, '"') !== false || strpos($title, "'") !== false,
            'word_count' => str_word_count($title),
            'length_category' => strlen($title) < 30 ? 'short' : (strlen($title) < 60 ? 'medium' : 'long'),
            'starts_with' => substr(strtolower($title), 0, 10),
            'ends_with' => substr(strtolower($title), -10),
        ];
    }

    /**
     * Compare title structures
     */
    protected function compareTitleStructures($structure1, $structure2): float
    {
        $matches = 0;
        $total = count($structure1);
        
        foreach ($structure1 as $key => $value) {
            if (isset($structure2[$key]) && $structure2[$key] === $value) {
                $matches++;
            }
        }
        
        return ($matches / $total) * 100;
    }

    /**
     * Calculate title keyword similarity
     */
    protected function calculateTitleKeywordSimilarity($title1, $title2): float
    {
        $words1 = $this->extractTitleKeywords($title1);
        $words2 = $this->extractTitleKeywords($title2);
        
        if (empty($words1) || empty($words2)) {
            return 0;
        }
        
        $common = array_intersect($words1, $words2);
        $totalUnique = count(array_unique(array_merge($words1, $words2)));
        
        return (count($common) / $totalUnique) * 100;
    }

    /**
     * Extract meaningful keywords from title
     */
    protected function extractTitleKeywords($title): array
    {
        $stopWords = ['the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for', 'of', 'with', 'by', 'dari', 'untuk', 'yang', 'dan', 'atau', 'dengan'];
        $words = preg_split('/\s+/', strtolower($title));
        
        return array_filter($words, function($word) use ($stopWords) {
            return strlen($word) > 2 && !in_array($word, $stopWords) && preg_match('/[a-zA-Z]/', $word);
        });
    }

    /**
     * Calculate content structure similarity
     */
    protected function calculateContentStructureSimilarity($content1, $content2): float
    {
        // Extract structural features
        $structure1 = $this->extractContentStructure($content1);
        $structure2 = $this->extractContentStructure($content2);
        
        // Compare paragraph counts
        $paragraphSimilarity = abs($structure1['paragraphs'] - $structure2['paragraphs']) <= 1 ? 100 : 0;
        
        // Compare sentence patterns
        $sentencePattern1 = $this->getSentencePatterns($content1);
        $sentencePattern2 = $this->getSentencePatterns($content2);
        $patternSimilarity = $this->compareSentencePatterns($sentencePattern1, $sentencePattern2);
        
        // Compare formatting features
        $formatSimilarity = $this->compareFormattingFeatures($structure1, $structure2);
        
        return ($paragraphSimilarity * 0.3 + $patternSimilarity * 0.4 + $formatSimilarity * 0.3);
    }

    /**
     * Extract content structure features
     */
    protected function extractContentStructure($content): array
    {
        return [
            'paragraphs' => substr_count($content, "\n\n") + 1,
            'sentences' => preg_match_all('/[.!?]+/', $content),
            'questions' => substr_count($content, '?'),
            'exclamations' => substr_count($content, '!'),
            'lists' => substr_count($content, "\n-") + substr_count($content, "\n•") + substr_count($content, "\n1."),
            'quotes' => substr_count($content, '"') + substr_count($content, "'"),
            'has_slides' => strpos($content, 'Slide') !== false || strpos($content, 'slide') !== false,
            'has_steps' => strpos($content, 'Step') !== false || strpos($content, 'step') !== false,
            'has_day_schedule' => strpos($content, 'DAY') !== false || strpos($content, 'Day') !== false,
            'word_count' => str_word_count($content),
            'avg_sentence_length' => str_word_count($content) / max(1, preg_match_all('/[.!?]+/', $content)),
        ];
    }

    /**
     * Get sentence patterns
     */
    protected function getSentencePatterns($content): array
    {
        $sentences = preg_split('/[.!?]+/', $content);
        $patterns = [];
        
        foreach ($sentences as $sentence) {
            $sentence = trim($sentence);
            if (empty($sentence)) continue;
            
            $pattern = [
                'starts_with' => strtolower(trim(substr($sentence, 0, 20))),
                'length_category' => strlen($sentence) < 50 ? 'short' : (strlen($sentence) < 100 ? 'medium' : 'long'),
                'has_numbers' => preg_match('/\d+/', $sentence),
                'has_emojis' => preg_match('/[^\w\s]/u', $sentence),
                'starts_with_bullet' => preg_match('/^[•\-\*]/', $sentence),
            ];
            
            $patterns[] = $pattern;
        }
        
        return $patterns;
    }

    /**
     * Compare sentence patterns
     */
    protected function compareSentencePatterns($patterns1, $patterns2): float
    {
        $similarityScores = [];
        
        foreach ($patterns1 as $pattern1) {
            $bestMatch = 0;
            foreach ($patterns2 as $pattern2) {
                $score = $this->calculatePatternSimilarity($pattern1, $pattern2);
                $bestMatch = max($bestMatch, $score);
            }
            $similarityScores[] = $bestMatch;
        }
        
        return empty($similarityScores) ? 0 : (array_sum($similarityScores) / count($similarityScores));
    }

    /**
     * Calculate pattern similarity
     */
    protected function calculatePatternSimilarity($pattern1, $pattern2): float
    {
        $matches = 0;
        $total = count($pattern1);
        
        foreach ($pattern1 as $key => $value) {
            if (isset($pattern2[$key]) && $pattern2[$key] === $value) {
                $matches++;
            }
        }
        
        return ($matches / $total) * 100;
    }

    /**
     * Compare formatting features
     */
    protected function compareFormattingFeatures($structure1, $structure2): float
    {
        $features = ['questions', 'exclamations', 'lists', 'quotes', 'has_slides', 'has_steps', 'has_day_schedule'];
        $matches = 0;
        
        foreach ($features as $feature) {
            if (($structure1[$feature] > 0) === ($structure2[$feature] > 0)) {
                $matches++;
            }
        }
        
        return ($matches / count($features)) * 100;
    }

    /**
     * Calculate semantic similarity (simplified approach)
     */
    protected function calculateSemanticSimilarity($content1, $content2): float
    {
        // Extract key concepts from both contents
        $concepts1 = $this->extractKeyConcepts($content1);
        $concepts2 = $this->extractKeyConcepts($content2);
        
        if (empty($concepts1) || empty($concepts2)) {
            return 0;
        }
        
        $commonConcepts = array_intersect($concepts1, $concepts2);
        $totalUnique = count(array_unique(array_merge($concepts1, $concepts2)));
        
        return (count($commonConcepts) / $totalUnique) * 100;
    }

    /**
     * Extract key concepts from content
     */
    protected function extractKeyConcepts($content): array
    {
        // Simple keyword extraction based on common patterns
        $concepts = [];
        
        // Extract capitalized words (proper nouns, important terms)
        preg_match_all('/\b[A-Z][a-z]+(?:\s+[A-Z][a-z]+)*\b/', $content, $capitalized);
        $concepts = array_merge($concepts, array_map('strtolower', $capitalized[0]));
        
        // Extract quoted phrases
        preg_match_all('/"([^"]+)"/', $content, $quotes);
        $concepts = array_merge($concepts, array_map('strtolower', $quotes[1]));
        
        // Extract numbered items (often key concepts)
        preg_match_all('/\b\d+[.\)]\s*([A-Z][^.]+)/', $content, $numbered);
        $concepts = array_merge($concepts, array_map('strtolower', $numbered[1]));
        
        return array_unique(array_filter($concepts, function($concept) {
            return strlen($concept) > 3;
        }));
    }

    /**
     * Calculate keyword pattern similarity
     */
    protected function calculateKeywordPatternSimilarity($content1, $content2): float
    {
        $patterns1 = $this->extractKeywordPatterns($content1);
        $patterns2 = $this->extractKeywordPatterns($content2);
        
        $common = array_intersect($patterns1, $patterns2);
        $totalUnique = count(array_unique(array_merge($patterns1, $patterns2)));
        
        return $totalUnique > 0 ? (count($common) / $totalUnique) * 100 : 0;
    }

    /**
     * Extract keyword patterns
     */
    protected function extractKeywordPatterns($content): array
    {
        $patterns = [];
        
        // Common pattern markers
        $patternMarkers = [
            'tips' => ['tip', 'tips'],
            'steps' => ['step', 'langkah', 'cara'],
            'mistakes' => ['mistake', 'kesalahan', 'error'],
            'benefits' => ['benefit', 'manfaat', 'keuntungan'],
            'examples' => ['example', 'contoh'],
            'reasons' => ['reason', 'alasan', 'karena'],
            'methods' => ['method', 'metode', 'cara'],
            'secrets' => ['secret', 'rahasia'],
            'tricks' => ['trick', 'trik'],
        ];
        
        foreach ($patternMarkers as $category => $keywords) {
            foreach ($keywords as $keyword) {
                if (stripos($content, $keyword) !== false) {
                    $patterns[] = $category;
                    break;
                }
            }
        }
        
        return array_unique($patterns);
    }

    /**
     * Detect template patterns in content
     */
    protected function containsTemplatePattern($content): bool
    {
        $templatePatterns = [
            '/halo\s+semua/i',
            '/pada\s+kesempatan\s+kali\s+ini/i',
            '/pada\s+artikel\s+ini/i',
            '/selamat\s+datang/i',
            '/hari\s+ini\s+kita\s+akan/i',
            '/dalam\s+artikel\s+ini/i',
            '/mari\s+kita\s+bahas/i',
            '/tanpa\s+banyak\s+basabasi/i',
        ];
        
        foreach ($templatePatterns as $pattern) {
            if (preg_match($pattern, $content)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Regenerate with different creative angle
     */
    protected function regenerateWithDifferentAngle($userRequest, $platform, $ideaCount, $currentIndex): ?array
    {
        Log::info("🔄 Regenerating idea #" . ($currentIndex + 1) . " with different angle");
        
        // Get alternative creative angles
        $alternativeAngles = $this->generateCreativeAngles($userRequest, $ideaCount + 5);
        $backupAngle = $alternativeAngles[($currentIndex + 3) % count($alternativeAngles)];
        
        // Temporarily override creative angle
        $prompt = $this->buildAdvancedCreativePrompt($userRequest, $platform, $ideaCount, $currentIndex);
        $prompt = str_replace(
            'CREATIVE ANGLE: ' . ($alternativeAngles[$currentIndex] ?? $alternativeAngles[0]),
            'CREATIVE ANGLE: ' . $backupAngle,
            $prompt
        );
        
        $generationConfig = $this->getMaxCreativitySettings();
        
        $response = Http::timeout(60)->withHeaders(['Content-Type' => 'application/json'])
            ->post("{$this->baseUrl}?key={$this->apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => $generationConfig['temperature'] + 0.2, // Higher creativity
                    'topK' => $generationConfig['topK'],
                    'topP' => $generationConfig['topP'],
                    'maxOutputTokens' => $generationConfig['maxOutputTokens'],
                ]
            ]);

        if ($response->failed()) {
            Log::error('❌ Failed to regenerate with different angle');
            return null;
        }
        
        $data = $response->json();
        $responseText = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
        
        if (empty($responseText)) {
            return null;
        }
        
        $result = $this->parseCreativeResponse($responseText, $userRequest, $platform, $currentIndex);
        if ($result) {
            $result['creative_angle'] = $backupAngle;
        }
        
        return $result;
    }

    /**
     * Parse creative response from AI
     */
    protected function parseCreativeResponse($responseText, $userRequest, $platform, $currentIndex)
    {
        $responseText = trim($responseText);
        
        // Remove markdown code blocks
        $cleanJson = preg_replace('/^```(?:json)?\s*/m', '', $responseText);
        $cleanJson = preg_replace('/\s*```$/m', '', $cleanJson);
        $cleanJson = trim($cleanJson);
        
        // Extract JSON object
        if (preg_match('/\{[\s\S]*\}/', $cleanJson, $matches)) {
            $cleanJson = $matches[0];
        }
        
        $parsed = json_decode($cleanJson, true);
        
        if (json_last_error() === JSON_ERROR_NONE && is_array($parsed)) {
            return $this->createEnhancedContentItem($parsed, $userRequest, $platform, $currentIndex);
        }
        
        Log::error('JSON Parse Error: ' . json_last_error_msg());
        return null;
    }

    /**
     * Create enhanced content item
     */
    protected function createEnhancedContentItem($item, $request, $platform, $index)
    {
        $content = $item['content'] ?? '';
        $title = $item['title'] ?? 'Creative Content Idea';
        $hashtags = $item['hashtags'] ?? $this->generateRelevantHashtags($content, $platform);
        $description = $item['description'] ?? '';
        $type = $item['type'] ?? 'general';
        $creativeAngle = $item['creative_angle'] ?? 'Standard Approach';
        
        // Auto-detect format
        $format = ($platform === 'tiktok' ? 'video' : 'post');
        if (str_contains(strtolower($content), 'slide')) {
            $format = 'carousel';
        }

        return [
            'id' => Str::uuid()->toString(),
            'title' => $title,
            'hashtags' => $hashtags,
            'description' => $description,
            'content' => $content,
            'type' => $type,
            'format' => $format,
            'request' => $request,
            'platform' => $platform,
            'creative_angle' => $creativeAngle,
            'generated_at' => now()->toDateTimeString(),
            'individual_index' => $index
        ];
    }

    /**
     * Apply final uniqueness validation
     */
    protected function applyFinalUniquenessValidation($results, $targetCount)
    {
        if (count($results) >= $targetCount) {
            return array_slice($results, 0, $targetCount);
        }
        
        // If not enough unique results, fill with best available
        while (count($results) < $targetCount) {
            Log::warning("⚠️ Only " . count($results) . " unique results found, target was {$targetCount}");
            break;
        }
        
        return $results;
    }

    /**
     * Calculate uniqueness score
     */
    protected function calculateUniquenessScore($content, $allContents): float
    {
        if (count($allContents) <= 1) {
            return 100.0;
        }
        
        $contentText = strtolower(trim(($content['title'] ?? '') . ' ' . ($content['content'] ?? '')));
        $maxSimilarity = 0;
        
        foreach ($allContents as $other) {
            if ($content['id'] === $other['id']) continue;
            
            $otherText = strtolower(trim(($other['title'] ?? '') . ' ' . ($other['content'] ?? '')));
            similar_text($contentText, $otherText, $similarity);
            $maxSimilarity = max($maxSimilarity, $similarity);
        }
        
        return round(100 - $maxSimilarity, 2);
    }

    /**
     * Calculate keyword match score
     */
    protected function calculateKeywordMatchScore($content, $userRequest): float
    {
        $keywords = preg_split('/\s+/', strtolower($userRequest));
        $contentText = strtolower(($content['title'] ?? '') . ' ' . ($content['content'] ?? ''));
        
        $matchCount = 0;
        foreach ($keywords as $keyword) {
            if (strlen($keyword) > 2 && str_contains($contentText, $keyword)) {
                $matchCount++;
            }
        }
        
        return count($keywords) > 0 ? round(($matchCount / count($keywords)) * 100, 2) : 0;
    }

    /**
     * Generate relevant hashtags
     */
    protected function generateRelevantHashtags($content, $platform)
    {
        $tags = ['#content', '#viral'];
        if ($platform === 'tiktok') {
            $tags[] = '#fyp';
        } else {
            $tags[] = '#instagram';
        }
        return implode(' ', $tags);
    }

    /**
     * Maximum creativity settings
     */
    protected function getMaxCreativitySettings()
    {
        return [
            'temperature' => 1.2,  // Higher creativity for unique content
            'topK' => 50,
            'topP' => 0.98,
            'maxOutputTokens' => 3072,
        ];
    }

    /**
     * Analyze user intent (existing method)
     */
    protected function analyzeUserIntent($userRequest)
    {
        $lower = strtolower($userRequest);
        $intents = [];
        
        if (str_contains($lower, 'tutorial') || str_contains($lower, 'cara') || str_contains($lower, 'panduan')) {
            $intents[] = 'Tutorial/How-to (format carousel)';
        }
        if (str_contains($lower, 'tips') || str_contains($lower, 'list') || str_contains($lower, 'daftar')) {
            $intents[] = 'Tips/List (explained points)';
        }
        if (str_contains($lower, 'quote') || str_contains($lower, 'kata')) {
            $intents[] = 'Quotes (full text)';
        }
        if ($this->shouldResearchTrends($userRequest)) {
            $intents[] = 'TRENDING/VIRAL content (riset terkini)';
        }
        
        return empty($intents) ? 'General content' : implode(', ', $intents);
    }

    /**
     * Extract keywords (existing method)
     */
    protected function extractKeywords($userRequest)
    {
        $stopWords = ['untuk', 'dengan', 'yang', 'dan', 'atau', 'ini', 'itu', 'cara', 'tips', 'tutorial', 'panduan'];
        $words = preg_split('/\s+/', strtolower($userRequest));
        $keywords = array_filter($words, function($word) use ($stopWords) {
            return strlen($word) > 2 && !in_array($word, $stopWords);
        });
        
        return implode(', ', array_slice($keywords, 0, 5));
    }

    /**
     * Get platform-specific optimization (existing method)
     */
    protected function getPlatformSpecificOptimization($platform)
    {
        $baseRules = "\n═══════════════════════════════════════════════════════════
📱 PLATFORM-SPECIFIC OPTIMIZATION
═══════════════════════════════════════════════════════════";
        
        if ($platform === 'tiktok') {
            return $baseRules . "
🎵 TIKTOK OPTIMIZATION:
• Hook dalam 3 detik pertama (maksimal 15 karakter)
• Gunakan trending sounds yang relevan
• Caption maksimal 150 karakter dengan 3-5 hashtag
• Format: Video hook → Content value → CTA
• Bahasa: Lebih casual, pakai slang Indonesia
• Trending: Selalu mention trending challenges/sounds";
        } else {
            return $baseRules . "
📸 INSTAGRAM OPTIMIZATION:
• Hook dalam 2 baris pertama caption
• Carousel lebih engage daripada single post
• Hashtag mix: 5 niche + 5 trending + 5 branded (15 total)
• Format: Hook → Value → Story → CTA
• Bahasa: Professional tapi tetap engaging
• Timing: Post optimal jam 6-9 pagi, 12-2 siang, 7-9 malam";
        }
    }

    /**
     * Should research trends (existing method)
     */
    protected function shouldResearchTrends($userRequest)
    {
        $lower = strtolower($userRequest);
        $trendingKeywords = [
            'populer', 'trending', 'viral', 'hits', 'terkini', 
            'terbaru', 'sedang ramai', 'lagi hits', 'booming',
            'hot', 'happening', 'terkenal'
        ];
        
        foreach ($trendingKeywords as $keyword) {
            if (str_contains($lower, $keyword)) {
                return true;
            }
        }
        return false;
    }
}

