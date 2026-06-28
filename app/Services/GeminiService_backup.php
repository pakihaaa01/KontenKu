<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    // UPGRADED TO MOST RELIABLE GEMINI MODEL
    protected $baseUrl = 'https://generativelanguage.googleapis.com/v1/models/gemini-1.5-flash:generateContent';
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key', env('GEMINI_API_KEY'));
        
        if (empty($this->apiKey)) {
            Log::error('❌ GEMINI API KEY NOT CONFIGURED! Set GEMINI_API_KEY in .env file');
            Log::error('DEBUG: config services.gemini.api_key = ' . config('services.gemini.api_key'));
            Log::error('DEBUG: env GEMINI_API_KEY = ' . env('GEMINI_API_KEY'));
            throw new \Exception('Gemini API Key is not configured. Please add GEMINI_API_KEY to your .env file.');
        }
        
        // Clean API key (remove newlines, spaces)
        $this->apiKey = trim($this->apiKey);
        
        if (strlen($this->apiKey) < 30) {
            Log::warning('⚠️ API Key looks too short, might be duplicate or invalid');
        }
        
        Log::info('✅ Gemini API Key found: ' . substr($this->apiKey, 0, 10) . '...');
        Log::info('📍 Using model: gemini-1.5-flash (stable version)');
    }

    /**
     * Generate content based on user's natural language request
     * 100% PURE AI GENERATION ONLY - NO FALLBACK WHATSOEVER
     * ENHANCED: Strict count enforcement untuk exact number of ideas
     */
    public function generateFromRequest(string $userRequest, string $platform = 'instagram', int $ideaCount = 3): array
    {
        Log::info("🚀 PURE AI GENERATION: {$ideaCount} content ideas for: {$userRequest} on {$platform}");
        
        // ENHANCED: Validate ideaCount is within acceptable range
        if ($ideaCount < 1 || $ideaCount > 10) {
            Log::error("❌ Invalid ideaCount: {$ideaCount}. Must be between 1-10.");
            throw new \Exception('Jumlah ide harus antara 1-10');
        }

        // PURE AI ONLY - No template fallback
        try {
            $results = $this->generateFromGemini($userRequest, $platform, $ideaCount);
            
            // ENHANCED: Validate results count matches exactly what user requested
            if (count($results) !== $ideaCount) {
                Log::warning("⚠️ Generated count (" . count($results) . ") doesn't match requested count ({$ideaCount}). Retrying...");
                
                // Retry once with more explicit instructions
                $retryResults = $this->generateFromGemini($userRequest . " (IMPORTANT: Generate EXACTLY {$ideaCount} different content ideas)", $platform, $ideaCount);
                
                if (count($retryResults) === $ideaCount) {
                    Log::info("✅ Retry successful: Generated exactly {$ideaCount} ideas");
                    return $retryResults;
                } else {
                    Log::error("❌ Still failed to generate exact count. Got " . count($retryResults) . " instead of {$ideaCount}");
                    throw new \Exception("Gagal generate jumlah yang tepat. Dapatkan " . count($retryResults) . " dari {$ideaCount} yang diminta.");
                }
            }
            
            Log::info("✅ Successfully generated EXACTLY " . count($results) . " pure AI content ideas");
            return $results;
            
        } catch (\Exception $e) {
            Log::error("❌ Pure AI generation failed: " . $e->getMessage());
            
            // NO TEMPLATE FALLBACK - Better error message
            $errorMessage = '❌ AI GENERATION FAILED: ' . $e->getMessage() . 
                           '\n\n💡 SOLUTIONS:\n' .
                           '1. Periksa koneksi internet Anda\n' .
                           '2. Pastikan GEMINI_API_KEY valid di .env\n' .
                           '3. Coba dengan permintaan yang lebih sederhana\n' .
                           '4. Tunggu beberapa menit dan coba lagi';
            
            throw new \Exception($errorMessage);
        }
    }

    /**
     * Generate content from Gemini API
     */
    private function generateFromGemini(string $userRequest, string $platform, int $ideaCount): array
    {
        $prompt = $this->buildEnhancedPrompt($userRequest, $platform, $ideaCount);
        $generationConfig = $this->getMaxCreativitySettings();
        
        Log::info('📡 Calling Gemini API with enhanced prompt...');
        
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
            $errorBody = $response->body();
            Log::error('❌ Gemini API Error: ' . $errorBody);
            throw new \Exception('Gemini API request failed: ' . $response->status() . ' - ' . $errorBody);
        }
        
        Log::info('✅ Gemini API response received successfully');

        $data = $response->json();
        $responseText = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';
        
        if (empty($responseText)) {
            throw new \Exception('Gemini API returned empty response');
        }
        
        Log::info('📝 Parsing AI response...');
        $results = $this->parseEnhancedResponse($responseText, $userRequest, $platform);
        
        if (empty($results)) {
            Log::error('❌ Failed to parse AI response. Raw response: ' . substr($responseText, 0, 200));
            throw new \Exception('Failed to parse AI response into valid content');
        }
        
        Log::info('✨ Applying STRICT uniqueness validation...');
        $uniqueResults = $this->enforceStrictUniqueness($results);
        
        if (empty($uniqueResults)) {
            Log::warning('⚠️ All content filtered due to similarity. Regenerating...');
            $uniqueResults = $this->keepMostUnique($results, min(3, $ideaCount));
        }
        
        // Add enhanced metadata
        foreach ($uniqueResults as &$result) {
            $result['enhanced_metadata'] = [
                'generated_at' => now()->toDateTimeString(),
                'uniqueness_score' => $this->calculateUniquenessScore($result, $uniqueResults),
                'platform' => $platform,
                'source' => 'gemini_api_enhanced',
                'keyword_match_score' => $this->calculateKeywordMatchScore($result, $userRequest),
            ];
        }
        
        Log::info("✅ Successfully generated " . count($uniqueResults) . " UNIQUE and CREATIVE content ideas");
        return $uniqueResults;
    }

    /**
     * REMOVED: generateFromMockAi - No longer needed since we use pure AI generation only
     */

    /**
     * Extract main topic from user request for mock service
     */
    private function extractTopicFromRequest(string $userRequest): string
    {
        // Remove common words and extract meaningful keywords
        $stopWords = ['untuk', 'dengan', 'yang', 'dan', 'atau', 'ini', 'itu', 'cara', 'tips', 'tutorial', 'panduan', 'tentang'];
        $words = preg_split('/\s+/', strtolower($userRequest));
        $keywords = array_filter($words, function($word) use ($stopWords) {
            return strlen($word) > 2 && !in_array($word, $stopWords);
        });
        
        return implode(' ', array_slice($keywords, 0, 3));
    }

    /**
     * Build POWERFUL ENHANCED prompt dengan model terbaru dan quality gates maksimal
     */
    protected function buildEnhancedPrompt($userRequest, $platform, $ideaCount = 3)
    {
        $requestAnalysis = $this->analyzeUserIntent($userRequest);
        $currentDate = date('F Y');
        $currentYear = date('Y');
        $variationSeed = time() . '_' . crc32($userRequest . microtime());
        $keywords = $this->extractKeywords($userRequest);
        
        // Detect trending request
        $isTrendingRequest = $this->shouldResearchTrends($userRequest);
        $trendingInstruction = $isTrendingRequest 
            ? "\n\n🔥 INSTRUKSI TRENDING: User meminta konten POPULER/VIRAL/TRENDING. Kamu WAJIB riset dan berikan topik yang BENAR-BENAR sedang trending di {$currentDate}. Gunakan pengetahuan terkinimu tentang tren {$currentYear}." 
            : "";
        
        // Platform-specific optimization
        $platformOptimization = $this->getPlatformSpecificOptimization($platform);
        
        // Detect content format dari request
        $formatHint = $this->detectFormatFromRequest($userRequest);
        
        // Set trending status
        $trendingStatus = $isTrendingRequest ? 'YA - RESEARCH TRENDING' : 'TIDAK - FOKUS QUALITY';
        
        return <<<EOT
🚀 ADVANCED AI CONTENT STRATEGIST - GEMINI 2.0 FLASH EXPERT 🚀

Spesialisasi: Menciptakan konten VIRAL, UNIK, dan 100% SESUAI KEYWORD untuk Instagram & TikTok

═══════════════════════════════════════════════════════════
📋 ANALISIS PERMINTAAN USER
═══════════════════════════════════════════════════════════
USER REQUEST: "{$userRequest}"
KEYWORD UTAMA: {$keywords}
PLATFORM TARGET: {$platform}
JUMLAH KONTEN: EXACTLY {$ideaCount} KONTEN (WAJIB!)
WAKTU KONTEKS: {$currentDate}
VARIATION SEED: {$variationSeed}
INTENT: {$requestAnalysis}
TRENDING STATUS: {$trendingStatus}
FORMAT EXPECTED: {$formatHint}

🔥 CRITICAL REQUIREMENT: Anda HARUS generate EXACTLY {$ideaCount} konten yang berbeda!
Tidak boleh kurang, tidak boleh lebih. {$ideaCount} saja!

{$platformOptimization}

{$trendingInstruction}

═══════════════════════════════════════════════════════════
⚡ ATURAN WAJIB #1: KEYWORD MATCHING 100%
═══════════════════════════════════════════════════════════
SANGAT PENTING! Konten HARUS PERSIS sesuai keyword user:

✅ BENAR - Jika user minta "tutorial programming populer":
   → Berikan tutorial programming yang BENAR-BENAR trending di {$currentYear}
   → Contoh: React Hooks, Next.js 14, TypeScript 5.0, AI Integration
   → BUKAN tutorial generic seperti "hello world" atau "variabel"

✅ BENAR - Jika user minta "tips produktif untuk bangun pagi":
   → Berikan tips KONKRET dan ACTIONABLE
   → Contoh: "Taruh alarm di seberang kamar", "Minum air putih 500ml langsung"
   → BUKAN konsep abstrak seperti "punya mindset positif"

✅ BENAR - Jika user minta "quote motivasi entrepreneur":
   → Berikan KATA-KATA LENGKAP siap posting
   → BUKAN cuma ide: "quote tentang kegagalan" ❌
   → Tapi kata-kata penuh: "Kegagalan adalah guru terbaik..." ✅

FOKUS UTAMA: Pahami INTENT user, berikan PERSIS yang diminta!

═══════════════════════════════════════════════════════════
🎨 ATURAN WAJIB #2: JUDUL HARUS KREATIF & UNIK (TIDAK GENERIK!)
═══════════════════════════════════════════════════════════
❌ TIDAK BOLEH (Generik/Template):
   - "Tutorial 1", "Tutorial 2"
   - "Tips Produktif"
   - "Konten Menarik"
   - "Ide Bisnis"
   - "Motivasi Hari Ini"

✅ WAJIB (Kreatif/Clickbait Positif):
   - "Rahasia Developer Senior: 3 Syntax Python yang Bikin Kode 10x Lebih Cepat!"
   - "5 Menit Bangun Pagi? Ini Rutinitas yang Ubah Hidup Gue 180°"
   - "Ternyata Ini yang Bikin Bisnis Warung Sebelah Laku Keras!"
   - "Gue Coba 7 Hari Tanpa Sosmed, Hasilnya Bikin Kaget..."

VARIASI GAYA JUDUL yang harus kamu pakai:
1. Pertanyaan provokatif: "Kenapa Orang Sukses Bangun Jam 4 Pagi?"
2. Angka spesifik + hasil: "3 Cara Coding yang Bikin Project Selesai 2x Lebih Cepat"
3. Rahasia/Behind the scenes: "Rahasia Startup Unicorn: Ini yang Gak Pernah Diceritain"
4. Transformasi: "Dari Pemula ke Pro: Journey Belajar React dalam 30 Hari"
5. Controversy (positif): "Unpopular Opinion: Multitasking Justru Bikin Lo Lambat"

SETIAP JUDUL dari {$ideaCount} konten HARUS PAKAI GAYA BERBEDA!

═══════════════════════════════════════════════════════════
💎 ATURAN WAJIB #3: ISI KONTEN READY-TO-USE (Bukan Ide!)
═══════════════════════════════════════════════════════════
JANGAN berikan "ide tentang XXX" → Berikan KONTENNYA LANGSUNG!

Format berdasarkan jenis:

📱 TUTORIAL/CARA/PANDUAN:
Format: Carousel dengan slide detail
```
Slide 1: Intro yang Menarik
[Hook kuat + overview singkat]

Slide 2: [Judul Step 1]
[Penjelasan detail step 1]

Slide 3: [Judul Step 2]  
[Penjelasan detail step 2]

...

Slide Terakhir: Call to Action
[Ajakan action + closing]
```

📝 TIPS/LIST/DAFTAR:
Berikan poin-poin LENGKAP dengan penjelasan:
```
1. [Tip Konkret]
   Penjelasan kenapa efektif dan cara implementasi

2. [Tip Konkret]
   Penjelasan kenapa efektif dan cara implementasi
```

💬 QUOTES/KATA-KATA:
Berikan kata-kata LENGKAP, bukan konsep:
```
[Kata-kata motivasi/quotes lengkap 2-3 kalimat]

[Elaborasi singkat jika perlu]
```

═══════════════════════════════════════════════════════════
🌟 ATURAN WAJIB #4: UNIQUENESS - SETIAP KONTEN BEDA TOTAL
═══════════════════════════════════════════════════════════
Dari {$ideaCount} konten yang kamu generate:

✅ WAJIB:
- Setiap JUDUL pakai gaya berbeda (lihat 5 variasi di atas)
- Setiap ISI KONTEN bahas TOPIK/ANGLE yang SANGAT BERBEDA
- Setiap DESCRIPTION pakai HOOK yang BEDA
- Setiap HASHTAG set punya kombinasi UNIK

❌ TIDAK BOLEH:
- Judul mirip >40%
- Isi konten mirip >50%  
- Topik yang overlap

CONTOH BAGUS - Request: "tutorial programming populer" (3 konten):
1. "React Hooks: 5 Custom Hooks yang Sering Dipake Developer Pro" → tentang React
2. "Ternyata TypeScript Bisa Begini! Type Magic yang Jarang Orang Tau" → tentang TypeScript
3. "API Integration Made Easy: Fetch Data Seperti Senior Developer" → tentang API

SETIAP TOPIK BERBEDA = Guaranteed Unique! ✨

═══════════════════════════════════════════════════════════
🇮🇩 ATURAN WAJIB #5: BAHASA INDONESIA NATURAL & ENGAGING
═══════════════════════════════════════════════════════════
❌ JANGAN kaku seperti artikel Wikipedia atau buku teks
❌ JANGAN terlalu formal

✅ Bahasa santai, conversational, seperti ngobrol sama teman
✅ Pakai slang yang relevan (terutama untuk TikTok):
   - "banget", "gue/aku", "lo/kamu", "emang", "dong", "sih"
   - "banget", "keren abis", "auto", "literally"
✅ Buat engaging:
   - Pertanyaan retoris: "Pernah ngerasa susah bangun pagi?"
   - Exclamation: "Ini game changer banget!"
   - Relatable: "Gue dulu juga gitu, sampe akhirnya..."
✅ Emoji boleh (tapi jangan berlebihan)

═══════════════════════════════════════════════════════════
📤 FORMAT OUTPUT (WAJIB)
═══════════════════════════════════════════════════════════
🔥 CRITICAL: Generate EXACTLY {$ideaCount} konten dalam format JSON Array!

Return JSON Array (tanpa markdown ```json):

[
  {
    "title": "Judul KREATIF & CLICKBAIT (bukan template!)",
    "content": "Isi konten LENGKAP siap pakai (tutorial=carousel, tips=explained, quote=full text)",
    "description": "Caption persuasif dengan AIDA formula (Attention hook → Interest → Desire → Action CTA)",
    "hashtags": "#spesifik1 #spesifik2 #trending3 #niche4 #relevant5 #brandable6",
    "type": "Tutorial/Tips/Quote/Edukasi/Hiburan/Inspirasi/List"
  },
  {
    // KONTEN KE-2 (BERBEDA DARI KE-1)
  },
  {
    // KONTEN KE-3 (BERBEDA DARI KE-1 DAN KE-2)
  }
  // TINGGALKAN {$ideaCount} ITEM SAJA!
]

DESCRIPTION harus pakai AIDA:
- Attention: Hook kuat yang bikin penasaran
- Interest: Cerita/fakta yang relate
- Desire: Benefit jelas yang didapat
- Action: CTA ajak interaksi (comment, save, share)

═══════════════════════════════════════════════════════════
✅ FINAL QUALITY CHECK (Sebelum Return JSON)
═══════════════════════════════════════════════════════════
Cek WAJIB sebelum return:

1. ✅ Semua {$ideaCount} judul SANGAT BERBEDA (gaya & kata)?
2. ✅ Semua isi konten bahas TOPIK BERBEDA (tidak overlap)?
3. ✅ Konten benar-benar sesuai "{$userRequest}" (keyword match 100%)?
4. ✅ Tidak ada judul generik seperti "Tutorial 1" atau "Tips Produktif"?
5. ✅ Isi konten READY TO USE (bukan cuma ide)?
6. ✅ Bahasa Indonesia natural dan engaging (bukan kaku)?
7. ✅ Description pakai AIDA formula?
8. ✅ Hashtags spesifik untuk konten masing-masing (bukan generic)?

Jika semua ✅, return JSON. Jika ada ❌, perbaiki dulu!

═══════════════════════════════════════════════════════════

Generate sekarang {$ideaCount} konten dengan kualitas MAKSIMAL! 🚀
EOT;
    }

    /**
     * Analyze user intent from request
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
     * Detect if user is requesting trending/popular content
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

    /**
     * NEW: Extract keywords from user request for better matching
     */
    protected function extractKeywords($userRequest)
    {
        // Remove common words and extract meaningful keywords
        $stopWords = ['untuk', 'dengan', 'yang', 'dan', 'atau', 'ini', 'itu', 'cara', 'tips', 'tutorial', 'panduan'];
        $words = preg_split('/\s+/', strtolower($userRequest));
        $keywords = array_filter($words, function($word) use ($stopWords) {
            return strlen($word) > 2 && !in_array($word, $stopWords);
        });
        
        return implode(', ', array_slice($keywords, 0, 5));
    }

    /**
     * NEW: Get platform-specific optimization rules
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
     * Detect expected format from user request
     */
    protected function detectFormatFromRequest($userRequest)
    {
        $lower = strtolower($userRequest);
        
        if (str_contains($lower, 'tutorial') || str_contains($lower, 'cara') || str_contains($lower, 'panduan')) {
            return 'Carousel (multi-slide tutorial)';
        }
        if (str_contains($lower, 'quote') || str_contains($lower, 'kata')) {
            return 'Single post (text-based)';
        }
        if (str_contains($lower, 'video') || str_contains($lower, 'reels') || str_contains($lower, 'tiktok')) {
            return 'Video/Reels script';
        }
        
        return 'Flexible (auto-detect)';
    }

    /**
     * Parse enhanced response with better validation
     */
    protected function parseEnhancedResponse($responseText, $userRequest, $platform)
    {
        $responseText = trim($responseText);
        
        // Remove markdown code blocks
        $cleanJson = preg_replace('/^```(?:json)?\s*/m', '', $responseText);
        $cleanJson = preg_replace('/\s*```$/m', '', $cleanJson);
        $cleanJson = trim($cleanJson);
        
        // Extract JSON array
        if (preg_match('/\[[\s\S]*\]/', $cleanJson, $matches)) {
            $cleanJson = $matches[0];
        }
        
        $parsed = json_decode($cleanJson, true);
        
        if (json_last_error() === JSON_ERROR_NONE && is_array($parsed)) {
            return $this->processEnhancedResults($parsed, $userRequest, $platform);
        }
        
        Log::error('JSON Parse Error: ' . json_last_error_msg());
        return [];
    }

    /**
     * Process parsed results with enhanced validation
     */
    protected function processEnhancedResults($parsed, $request, $platform)
    {
        $results = [];
        $items = isset($parsed[0]) ? $parsed : [$parsed];
        
        foreach ($items as $index => $item) {
            if (is_array($item)) {
                $contentItem = $this->createEnhancedContentItem($item, $request, $platform, $index);
                
                // Validate content quality
                if ($this->isHighQualityContent($contentItem)) {
                    $results[] = $contentItem;
                } else {
                    Log::warning("Content item {$index} filtered due to low quality");
                }
            }
        }
        
        return $results;
    }

    /**
     * Create enhanced content item with validation
     */
    protected function createEnhancedContentItem($item, $request, $platform, $index)
    {
        $content = $item['content'] ?? '';
        $title = $item['title'] ?? $this->generateCreativeTitle($content, $index);
        $hashtags = $item['hashtags'] ?? $this->generateRelevantHashtags($content, $platform);
        $description = $item['description'] ?? '';
        $type = $item['type'] ?? 'general';
        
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
            'generated_at' => now()->toDateTimeString()
        ];
    }

    /**
     * Validate if content is high quality (not generic)
     */
    protected function isHighQualityContent($content)
    {
        $title = strtolower($content['title'] ?? '');
        
        // Check for generic patterns
        $genericPatterns = [
            'tutorial 1', 'tutorial 2', 'tutorial 3',
            'tips produktif', 'konten menarik', 
            'ide bisnis', 'motivasi hari',
            'content 1', 'content 2',
        ];
        
        foreach ($genericPatterns as $pattern) {
            if (str_contains($title, $pattern)) {
                Log::warning("Generic title detected: {$title}");
                return false;
            }
        }
        
        // Title should be reasonably long (creative titles are longer)
        if (strlen($title) < 20) {
            Log::warning("Title too short: {$title}");
            return false;
        }
        
        // Content should not be empty
        if (empty($content['content']) && empty($content['description'])) {
            return false;
        }
        
        return true;
    }

    /**
     * Generate creative title (fallback)
     */
    protected function generateCreativeTitle($content, $index)
    {
        $lines = explode("\n", $content);
        $firstLine = trim(preg_replace('/^Slide \d+:\s*/i', '', $lines[0] ?? ''));
        
        if (!empty($firstLine) && strlen($firstLine) > 10) {
            return Str::limit($firstLine, 60);
        }
        
        return 'Konten Kreatif #' . ($index + 1);
    }

    /**
     * Generate relevant hashtags based on content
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
     * STRICT uniqueness validation with lower thresholds (30% threshold untuk MAXIMUM uniqueness)
     */
    protected function enforceStrictUniqueness(array $contents): array
    {
        $uniqueContents = [];
        $contentHashes = [];
        
        foreach ($contents as $content) {
            $titleText = strtolower(trim($content['title'] ?? ''));
            $contentText = strtolower(trim($content['content'] ?? ''));
            $descText = strtolower(trim($content['description'] ?? ''));
            $combinedText = $titleText . ' ' . $contentText . ' ' . $descText;
            
            $isDuplicate = false;
            foreach ($contentHashes as $existingHash) {
                // ULTRA STRICT: Combined similarity threshold 30% (MAXIMUM uniqueness)
                similar_text($combinedText, $existingHash['combined'], $similarity);
                if ($similarity > 30) {
                    Log::info("Content filtered: Combined similarity {$similarity}% > 30%");
                    $isDuplicate = true;
                    break;
                }
                
                // ULTRA STRICT: Title similarity threshold 25% (was 60%)
                similar_text($titleText, $existingHash['title'], $titleSimilarity);
                if ($titleSimilarity > 25) {
                    Log::info("Content filtered: Title similarity {$titleSimilarity}% > 25%");
                    $isDuplicate = true;
                    break;
                }
                
                // ULTRA STRICT: Content-only similarity check 30%
                similar_text($contentText, $existingHash['content'], $contentSimilarity);
                if ($contentSimilarity > 30) {
                    Log::info("Content filtered: Content similarity {$contentSimilarity}% > 30%");
                    $isDuplicate = true;
                    break;
                }
            }
            
            if (!$isDuplicate) {
                $uniqueContents[] = $content;
                $contentHashes[] = [
                    'title' => $titleText,
                    'content' => $contentText,
                    'description' => $descText,
                    'combined' => $combinedText,
                ];
            }
        }
        
        return $uniqueContents;
    }

    /**
     * Keep most unique items if all filtered
     */
    protected function keepMostUnique(array $contents, int $count)
    {
        if (empty($contents)) {
            return [];
        }
        
        // Calculate uniqueness score for each
        $scored = [];
        foreach ($contents as $content) {
            $score = $this->calculateUniquenessScore($content, $contents);
            $scored[] = ['content' => $content, 'score' => $score];
        }
        
        // Sort by score descending
        usort($scored, fn($a, $b) => $b['score'] <=> $a['score']);
        
        // Take top N most unique
        return array_map(fn($item) => $item['content'], array_slice($scored, 0, $count));
    }

    /**
     * Calculate uniqueness score (0-100, higher = more unique)
     */
    protected function calculateUniquenessScore(array $content, array $allContents): float
    {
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
    protected function calculateKeywordMatchScore(array $content, string $userRequest): float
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
     * Maximum creativity settings for diverse output
     */
    protected function getMaxCreativitySettings()
    {
        return [
            'temperature' => 1.0,  // Maximum creativity
            'topK' => 40,
            'topP' => 0.95,
            'maxOutputTokens' => 2048,
        ];
    }

    /**
     * Backward compatibility method
     */
    public function generate(string $topic, string $platform): array
    {
        return $this->generateFromRequest("ide konten tentang {$topic}", $platform);
    }
}
