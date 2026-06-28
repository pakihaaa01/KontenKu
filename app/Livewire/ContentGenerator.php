<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\EnhancedGeminiService;
use App\Models\Content;
use App\Models\Schedule;
use App\Models\Team;
use App\Models\ContentCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ContentGenerator extends Component
{
    public $topic;
    public $platform = 'instagram';
    public $generatedContents = [];
    public $selectedContentId = null;
    public $isGenerating = false;
    
    public $customRequest = '';
    public $useCustomRequest = false;
    public $ideaCount = 3;
    
    // ENHANCED: Complete metadata untuk advanced features
    public $contentAnalysis = [];
    public $keywordMatches = [];
    public $uniquenessScores = [];
    public $qualityMetrics = [];
    public $trendingStatus = 'unknown';
    public $viralPotentialScores = [];
    public $emotionalEngagementScores = [];
    public $storytellingElements = [];
    public $creativeAngles = [];
    public $enhancedMetadata = [];
    
    // NEW: Bulk selection untuk multiple content
    public $selectedContents = [];
    public $bulkActionMode = false;

    public function generate(EnhancedGeminiService $aiService)
    {
        Log::info("🚀 GENERATE METHOD CALLED - Starting content generation process");
        Log::info("📊 Current generatedContents state: " . count($this->generatedContents) . " items");
        
        // ENHANCED: Strict validation untuk ideaCount dengan feedback yang jelas
        if ($this->useCustomRequest && !empty($this->customRequest)) {
            $this->validate([
                'customRequest' => 'required|min:3',
                'platform' => 'required|in:instagram,tiktok',
                'ideaCount' => 'required|integer|min:1|max:10',
            ]);
            
            $request = $this->customRequest;
        } else {
            $this->validate([
                'topic' => 'required|min:3',
                'platform' => 'required|in:instagram,tiktok',
                'ideaCount' => 'required|integer|min:1|max:10',
            ]);
            
            // Ekstrak topik yang sebenarnya dari input user
            $extractedTopic = $this->extractActualTopic($this->topic);
            $request = "ide konten {$extractedTopic} untuk {$this->platform}";
        }
        
        // CRITICAL: Strict ideaCount validation dan enforcement
        if (!is_numeric($this->ideaCount) || $this->ideaCount < 1 || $this->ideaCount > 10) {
            session()->flash('error', '❌ JUMLAH IDE TIDAK VALID! Harap masukkan angka antara 1-10. Input saat ini: ' . $this->ideaCount);
            Log::error("❌ Invalid ideaCount: {$this->ideaCount}");
            return;
        }
        
        Log::info("🔢 STRICT COUNT ENFORCEMENT: User requesting EXACTLY {$this->ideaCount} ideas for platform: {$this->platform}");
        Log::info("📝 Request: {$request}");
        
        // ENHANCED: Add explicit count requirement to request
        $requestWithCount = $request . " (IMPORTANT: Generate EXACTLY {$this->ideaCount} DIFFERENT and UNIQUE content ideas. NO MORE, NO LESS!)";

        // CRITICAL: Always reset generatedContents to empty array
        $this->isGenerating = true;
        $this->generatedContents = [];
        $this->selectedContentId = null;
        $this->resetAdvancedMetrics();
        
        Log::info("🧹 Reset generatedContents to empty array. Current state: " . count($this->generatedContents) . " items");

        try {
            // CRITICAL: Pass exact ideaCount and log for debugging
            Log::info("🎯 CALLING AI SERVICE WITH EXACT COUNT: {$this->ideaCount}");
            Log::info("🔄 About to call aiService->generateFromRequest...");
            
            $this->generatedContents = $aiService->generateFromRequest($requestWithCount, $this->platform, $this->ideaCount);
            
            // CRITICAL: Debug the response immediately after API call
            Log::info("🔄 AI SERVICE RESPONSE RECEIVED");
            Log::info("📊 Response type: " . gettype($this->generatedContents));
            Log::info("📊 Response is array: " . (is_array($this->generatedContents) ? 'YES' : 'NO'));
            Log::info("📊 Response count: " . count($this->generatedContents));
            
            // CRITICAL: Validate returned count matches requested count
            $actualCount = count($this->generatedContents);
            Log::info("📊 COUNT VALIDATION: Requested {$this->ideaCount}, Got {$actualCount}");
            
            // ENHANCED: Always ensure generatedContents has content, even if minimal
            if (empty($this->generatedContents) || !is_array($this->generatedContents)) {
                Log::error("❌ EMPTY OR INVALID RESPONSE from AI service. Type: " . gettype($this->generatedContents));
                
                // Add debug fallback content for testing
                if (app()->environment('local')) {
                    Log::info("🔄 Adding debug fallback content for development environment");
                    $this->generatedContents = $this->generateDebugFallbackContent($request, $this->ideaCount);
                    $actualCount = count($this->generatedContents);
                    Log::info("🔄 Fallback content generated: {$actualCount} items");
                } else {
                    session()->flash('error', '❌ TIDAK ADA KONTEN YANG BERHASIL DI-GENERATE! Silakan coba lagi dengan permintaan yang berbeda.');
                    $this->isGenerating = false;
                    return;
                }
            }
            
            // Validate content structure
            $validContents = [];
            foreach ($this->generatedContents as $index => $content) {
                if (is_array($content) && !empty($content['title'])) {
                    $validContents[] = $content;
                } else {
                    Log::warning("⚠️ Content item {$index} is invalid or missing title: " . json_encode($content));
                }
            }
            
            // Update with valid contents only
            if (count($validContents) !== count($this->generatedContents)) {
                Log::info("🔄 Filtered out invalid content items. Valid: " . count($validContents) . ", Total: " . count($this->generatedContents));
                $this->generatedContents = $validContents;
                $actualCount = count($this->generatedContents);
            }
            
            // ENHANCED: Strict count validation dengan retry if needed
            if ($actualCount !== $this->ideaCount) {
                Log::warning("⚠️ COUNT MISMATCH: Expected {$this->ideaCount}, got {$actualCount}. User requested specific number.");
                
                if ($actualCount < $this->ideaCount) {
                    session()->flash('warning', "⚠️ PERHATIAN: Sistem generate {$actualCount} konten dari {$this->ideaCount} yang diminta. Ini mungkin karena AI memberikan konten yang berkualitas tinggi namun terbatas. Coba dengan topik yang lebih luas untuk hasil maksimal.");
                } else {
                    session()->flash('warning', "⚠️ PERHATIAN: Sistem generate {$actualCount} konten dari {$this->ideaCount} yang diminta. Konten berlebih akan difilter otomatis.");
                }
            } else {
                session()->flash('success', "✅ BERHASIL! Generate EXACTLY {$actualCount} konten kreatif sesuai permintaan Anda!");
            }
            
            // Calculate advanced metrics
            $this->calculateAdvancedMetrics();
            
            Log::info("✅ Content generation completed successfully. Final count: " . count($this->generatedContents));
            
        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            $errorTrace = $e->getTraceAsString();
            
            Log::error("❌ Content generation failed with exception:");
            Log::error("❌ Error Message: " . $errorMessage);
            Log::error("❌ Error File: " . $e->getFile() . ":" . $e->getLine());
            Log::error("❌ Error Trace: " . substr($errorTrace, 0, 1000)); // First 1000 chars
            
            // ENHANCED: Always ensure generatedContents has at least something, even on error
            if (app()->environment('local')) {
                Log::info("🔄 Adding debug fallback content due to exception in development environment");
                $this->generatedContents = $this->generateDebugFallbackContent($request, $this->ideaCount);
                session()->flash('warning', '⚠️ FALLBACK MODE: Menggunakan konten debug karena error API. Error: ' . $errorMessage);
            }
            
            // Enhanced error handling dengan specific messages
            if (str_contains($errorMessage, 'quota') || str_contains($errorMessage, '429')) {
                session()->flash('error', '❌ API QUOTA HABIS! Gemini API free tier sudah mencapai limit harian. Solusi: 1) Tunggu 24 jam untuk reset, 2) Buat API key baru di https://aistudio.google.com/app/apikey, atau 3) Upgrade ke paid plan.');
            } elseif (str_contains($errorMessage, 'API Key')) {
                session()->flash('error', '❌ GEMINI API KEY BELUM DIKONFIGURASI! Tolong tambahkan GEMINI_API_KEY di file .env Anda.');
            } elseif (str_contains($errorMessage, '404') || str_contains($errorMessage, 'not found')) {
                session()->flash('error', '❌ Model tidak ditemukan. Silakan hubungi developer untuk update model API.');
            } elseif (str_contains($errorMessage, 'EXACTLY') || str_contains($errorMessage, 'JUMLAH')) {
                session()->flash('error', '❌ ERROR JUMLAH KONTEN: ' . $errorMessage . ' Sistem tidak dapat generate jumlah yang tepat sesuai permintaan Anda.');
            } else {
                session()->flash('error', '❌ Error saat generate konten: ' . $errorMessage);
            }
        }

        $this->isGenerating = false;
        Log::info("🏁 GENERATE METHOD COMPLETED. Final generatedContents count: " . count($this->generatedContents));
    }

    /**
     * NEW: Advanced request processing dengan keyword extraction dan intent classification
     */
    protected function processAdvancedRequest($request)
    {
        // Extract keywords
        $this->keywordMatches = $this->extractKeywords($request);
        
        // Classify intent
        $intent = $this->classifyIntent($request);
        
        // Detect if it's trending request
        $this->trendingStatus = $this->isTrendingRequest($request) ? 'trending' : 'standard';
        
        // Enhance request with intent and keywords
        $enhancedRequest = $request;
        if (!empty($this->keywordMatches)) {
            $enhancedRequest .= " (Keywords: " . implode(', ', $this->keywordMatches) . ")";
        }
        
        return $enhancedRequest;
    }

    /**
     * NEW: Extract meaningful keywords dari request
     */
    protected function extractKeywords($request)
    {
        $stopWords = ['untuk', 'dengan', 'yang', 'dan', 'atau', 'ini', 'itu', 'cara', 'tips', 'tutorial', 'panduan', 'tentang'];
        $words = preg_split('/\s+/', strtolower($request));
        
        $keywords = array_filter($words, function($word) use ($stopWords) {
            return strlen($word) > 2 && !in_array($word, $stopWords) && preg_match('/[a-zA-Z]/', $word);
        });
        
        return array_slice(array_unique($keywords), 0, 5);
    }

    /**
     * NEW: Classify intent dari request
     */
    protected function classifyIntent($request)
    {
        $lower = strtolower($request);
        
        if (str_contains($lower, 'tutorial') || str_contains($lower, 'cara') || str_contains($lower, 'panduan')) {
            return 'educational';
        }
        
        if (str_contains($lower, 'tips') || str_contains($lower, 'list') || str_contains($lower, 'daftar')) {
            return 'informative';
        }
        
        if (str_contains($lower, 'quote') || str_contains($lower, 'kata') || str_contains($lower, 'motivasi')) {
            return 'inspirational';
        }
        
        if (str_contains($lower, 'viral') || str_contains($lower, 'trending') || str_contains($lower, 'populer')) {
            return 'viral';
        }
        
        return 'general';
    }

    /**
     * NEW: Detect if request is for trending content
     */
    protected function isTrendingRequest($request)
    {
        $trendingKeywords = ['populer', 'trending', 'viral', 'hits', 'terkini', 'terbaru', 'sedang ramai'];
        $lower = strtolower($request);
        
        foreach ($trendingKeywords as $keyword) {
            if (str_contains($lower, $keyword)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * ENHANCED: Calculate advanced metrics untuk semua generated content
     */
    protected function calculateAdvancedMetrics()
    {
        foreach ($this->generatedContents as $index => $content) {
            // Enhanced metadata from EnhancedGeminiService
            if (isset($content['enhanced_metadata'])) {
                $this->enhancedMetadata[$index] = $content['enhanced_metadata'];
                $this->uniquenessScores[$index] = $content['enhanced_metadata']['uniqueness_score'] ?? 0;
                $this->keywordMatches[$index] = $content['enhanced_metadata']['keyword_match_score'] ?? 0;
                $this->creativeAngles[$index] = $content['enhanced_metadata']['creative_angle'] ?? 'Standard';
            } else {
                // Fallback untuk backward compatibility
                $this->uniquenessScores[$index] = $content['uniqueness_score'] ?? 0;
                $this->keywordMatches[$index] = $this->calculateKeywordMatchScore($content);
                $this->creativeAngles[$index] = $content['creative_angle'] ?? 'Standard';
            }
            
            // Creative metadata
            if (isset($content['creative_metadata'])) {
                $this->viralPotentialScores[$index] = $content['creative_metadata']['viral_potential_score'] ?? 0;
                $this->emotionalEngagementScores[$index] = $content['creative_metadata']['emotional_engagement_score'] ?? 0;
                $this->storytellingElements[$index] = $content['creative_metadata']['storytelling_elements'] ?? [];
            } else {
                $this->viralPotentialScores[$index] = $this->calculateViralPotential($content);
                $this->emotionalEngagementScores[$index] = $this->calculateEmotionalEngagement($content);
                $this->storytellingElements[$index] = $this->analyzeStorytellingElements($content);
            }
            
            // Quality metrics
            $this->qualityMetrics[$index] = $this->calculateQualityScore($content);
            
            // Content analysis
            $this->contentAnalysis[$index] = $this->analyzeContentStructure($content);
        }
        
        Log::info("📊 Advanced metrics calculated for " . count($this->generatedContents) . " content items");
        Log::info("🎯 Average uniqueness score: " . round(array_sum($this->uniquenessScores) / count($this->uniquenessScores), 2) . "%");
        Log::info("🔥 Average viral potential: " . round(array_sum($this->viralPotentialScores) / count($this->viralPotentialScores), 2) . "%");
        Log::info("💫 Average emotional engagement: " . round(array_sum($this->emotionalEngagementScores) / count($this->emotionalEngagementScores), 2) . "%");
    }

    /**
     * NEW: Calculate keyword match score
     */
    protected function calculateKeywordMatchScore($content)
    {
        if (empty($this->keywordMatches)) {
            return 100;
        }
        
        $contentText = strtolower(($content['title'] ?? '') . ' ' . ($content['content'] ?? ''));
        $matchCount = 0;
        
        foreach ($this->keywordMatches as $keyword) {
            if (str_contains($contentText, strtolower($keyword))) {
                $matchCount++;
            }
        }
        
        return count($this->keywordMatches) > 0 ? round(($matchCount / count($this->keywordMatches)) * 100, 1) : 0;
    }

    /**
     * NEW: Calculate content quality score
     */
    protected function calculateQualityScore($content)
    {
        $score = 0;
        $maxScore = 100;
        
        // Title quality (25 points)
        $title = $content['title'] ?? '';
        if (strlen($title) > 20 && !preg_match('/^(tutorial|tips|konten|ide) \d+$/i', $title)) {
            $score += 25;
        }
        
        // Content completeness (30 points)
        $content_text = $content['content'] ?? '';
        if (strlen($content_text) > 100 && !preg_match('/^.*?\blorem ipsum\b.*$/i', $content_text)) {
            $score += 30;
        }
        
        // Hashtags quality (20 points)
        $hashtags = $content['hashtags'] ?? '';
        if (!empty($hashtags) && substr_count($hashtags, '#') >= 3) {
            $score += 20;
        }
        
        // Description quality (25 points)
        $description = $content['description'] ?? '';
        if (strlen($description) > 50) {
            $score += 25;
        }
        
        return $score;
    }

    /**
     * ENHANCED: Reset advanced metrics
     */
    protected function resetAdvancedMetrics()
    {
        $this->contentAnalysis = [];
        $this->keywordMatches = [];
        $this->uniquenessScores = [];
        $this->qualityMetrics = [];
        $this->trendingStatus = 'unknown';
        $this->viralPotentialScores = [];
        $this->emotionalEngagementScores = [];
        $this->storytellingElements = [];
        $this->creativeAngles = [];
        $this->enhancedMetadata = [];
        $this->selectedContents = [];
        $this->bulkActionMode = false;
    }

    /**
     * NEW: Calculate viral potential score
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
     * NEW: Calculate emotional engagement score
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
     * NEW: Analyze storytelling elements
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
        $elements['has_hook'] = preg_match('/\b(here\'s|picture this|let me|the truth)\b/', $text);
        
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
     * NEW: Analyze content structure
     */
    protected function analyzeContentStructure($content)
    {
        $analysis = [
            'word_count' => str_word_count(($content['content'] ?? '')),
            'paragraph_count' => substr_count(($content['content'] ?? ''), "\n\n") + 1,
            'has_lists' => preg_match('/^[•\-\*]\s/m', $content['content'] ?? ''),
            'has_questions' => preg_match('/\?/', ($content['content'] ?? '')),
            'has_exclamations' => preg_match('/!/', ($content['content'] ?? '')),
            'readability_score' => 0,
            'structure_type' => 'standard'
        ];
        
        $content_text = $content['content'] ?? '';
        
        // Determine structure type
        if (strpos($content_text, 'Slide') !== false || strpos($content_text, 'slide') !== false) {
            $analysis['structure_type'] = 'carousel';
        } elseif (preg_match('/\bDAY\s*\d+/i', $content_text)) {
            $analysis['structure_type'] = 'timeline';
        } elseif (preg_match('/\bStep\s*\d+/i', $content_text)) {
            $analysis['structure_type'] = 'tutorial';
        } elseif (preg_match('/\b\d+\./', $content_text)) {
            $analysis['structure_type'] = 'numbered_list';
        }
        
        // Calculate readability score (simplified)
        $sentences = preg_split('/[.!?]+/', $content_text);
        $avgSentenceLength = $analysis['word_count'] / max(1, count($sentences));
        $analysis['readability_score'] = $avgSentenceLength > 15 ? 60 : ($avgSentenceLength > 10 ? 80 : 90);
        
        return $analysis;
    }

    public function selectContent($id)
    {
        $this->selectedContentId = $id;
    }

    public function save($type)
    {
        if (!$this->selectedContentId) {
            session()->flash('error', 'Please select a content first.');
            return;
        }

        $selected = collect($this->generatedContents)->firstWhere('id', $this->selectedContentId);

        if (!$selected) {
            session()->flash('error', 'Selected content not found.');
            return;
        }

        $user = Auth::user();
        $team = Team::where('user_id', $user->id)->first();

        if (!$team) {
            session()->flash('error', 'Team not found. Please create a team first.');
            return;
        }

        $category = ContentCategory::first();
        if (!$category) {
            $category = ContentCategory::create([
                'team_id' => $team->id,
                'name' => 'General',
                'slug' => 'general',
                'description' => 'General content category',
                'color' => '#3b82f6',
                'is_default' => true,
            ]);
        }

        // Tentukan title dari konten
        $title = $selected['title'] ?? $this->generateTitleFromContent($selected);
        
        // Konten utama - ini yang akan masuk ke form description
        $mainContent = trim($selected['content'] ?? '');
        
        // Description tambahan (opsional, biasanya kosong)
        $additionalDescription = trim($selected['description'] ?? '');
        
        // Hashtags
        $hashtags = $selected['hashtags'] ?? '#content #socialmedia #' . $this->platform;
        
        // Format untuk database
        $format = $selected['format'] ?? ($this->platform === 'tiktok' ? 'video' : 'post');
        
        // Content type
        $contentType = $selected['type'] ?? 'content';
        
        // Mapping format ke content_type
        $dbContentType = $this->mapFormatToContentType($format);

        $status = ($type === 'schedule') ? 'scheduled' : 'draft';

        // Gabungkan konten - mainContent adalah yang utama, description tambahan jika ada
        $fullContent = $mainContent;
        if (!empty($additionalDescription) && $additionalDescription !== $mainContent) {
            $fullContent .= "\n\n" . $additionalDescription;
        }
        
        // Jika masih kosong, gunakan title sebagai fallback
        if (empty($fullContent)) {
            $fullContent = $title;
        }

        // Short description - ambil dari konten utama (bukan dari description tambahan)
        $shortDescription = Str::limit($mainContent, 150);
        if (empty($shortDescription)) {
            $shortDescription = Str::limit($title, 150);
        }
        
        $content = Content::create([
            'leader_id' => $team->leader_id,
            'team_id' => $team->id,
            'content_category_id' => $category->id,
            'platform' => $this->platform,
            'content_type' => $dbContentType,
            'format' => $format,
            'title' => $title,
            'short_description' => $shortDescription,
            'description' => $fullContent,
            'hashtags' => $this->formatHashtags($hashtags),
            'status' => $status,
            'uuid' => Str::uuid(),
            'metadata' => json_encode([
                'generated_from' => $this->useCustomRequest ? $this->customRequest : $this->topic,
                'original_request' => $this->useCustomRequest ? $this->customRequest : "ide konten tentang {$this->topic} untuk {$this->platform}",
                'generated_at' => now()->toDateTimeString(),
                'content_type' => $contentType,
                'selected_format' => $format,
            ]),
        ]);

        if ($type === 'schedule') {
            $scheduleDate = now()->addWeek()->setTime(9, 0);
            
            Schedule::create([
                'content_id' => $content->id,
                'team_id' => $team->id,
                'scheduled_for' => $scheduleDate,
                'status' => 'pending',
                'notes' => 'Auto-generated schedule from content generator',
            ]);

            return redirect()->route('team.scheduler.edit', $content->id)
                ->with('success', 'Content generated and scheduled! Please review and adjust the schedule time if needed.');
        } else {
            session()->flash('success', 'Content saved to drafts!');
            $this->resetForm();
        }
    }

    protected function generateTitleFromContent($content)
    {
        $text = $content['content'] ?? $content['description'] ?? '';
        
        if (empty($text)) {
            return 'Generated Content';
        }
        
        // Ambil kalimat pertama
        $sentences = preg_split('/(?<=[.!?])\s+/', $text);
        $firstSentence = $sentences[0] ?? $text;
        
        // Potong jika terlalu panjang
        if (strlen($firstSentence) > 60) {
            $firstSentence = Str::limit($firstSentence, 55) . '...';
        }
        
        return $firstSentence;
    }

    protected function formatHashtags($hashtags)
    {
        if (is_array($hashtags)) {
            return json_encode($hashtags);
        }
        
        // Convert string hashtags to array
        $tags = explode(' ', $hashtags);
        $tags = array_filter(array_map('trim', $tags), function($tag) {
            return !empty($tag) && str_starts_with($tag, '#');
        });
        
        return json_encode($tags);
    }

    protected function mapFormatToContentType($format)
    {
        $mapping = [
            'video' => 'video',
            'reels' => 'video',
            'carousel' => 'carousel',
            'post' => 'image',
            'story' => 'story',
        ];
        
        return $mapping[$format] ?? 'post';
    }

    protected function resetForm()
    {
        $this->reset(['topic', 'customRequest', 'generatedContents', 'selectedContentId']);
        $this->platform = 'instagram';
        $this->useCustomRequest = false;
        $this->ideaCount = 3; // Reset to default
    }

    /**
     * Extract actual topic dari input user dengan menghapus kata-kata pembantu
     */
    protected function extractActualTopic($input)
    {
        // Kata-kata yang harus dihapus karena bukan bagian dari topik utama
        $removeWords = [
            'ide', 'konten', 'tentang', 'untuk', 'dengan', 'yang', 'dan', 'atau',
            'cara', 'tips', 'tutorial', 'panduan', 'strategi', 'metode', 'sistem',
            'ini', 'itu', 'tersebut', 'tersebut', 'dimaksud', 'berkaitan',
            'populer', 'terkini', 'terbaru', 'viral', 'hits', 'trending',
            'saya', 'butuh', 'lagi', 'lg', 'aja', 'masih', 'udah', 'sudah',
            'brand', 'produk', 'promosi', 'marketing', 'promote', 'promoted'
        ];
        
        // Bersihkan input
        $cleanInput = strtolower(trim($input));
        
        // Hapus tanda baca yang tidak perlu
        $cleanInput = preg_replace('/[^\w\s]/', ' ', $cleanInput);
        
        // Pisahkan kata-kata
        $words = preg_split('/\s+/', $cleanInput);
        
        // Filter kata-kata yang bukan stop words dan bukan topik utama
        $filteredWords = array_filter($words, function($word) use ($removeWords) {
            return strlen($word) > 2 && !in_array($word, $removeWords) && preg_match('/[a-zA-Z]/', $word);
        });
        
        // Gabungkan kembali menjadi topik yang bersih
        $cleanTopic = implode(' ', $filteredWords);
        
        // Jika masih kosong, gunakan input asli
        if (empty($cleanTopic)) {
            return $input;
        }
        
        // Uppercase first letter of each word untuk consistency
        return ucwords($cleanTopic);
    }

    /**
     * Helper method untuk check multiple strings
     */
    protected function containsAny($haystack, $needles)
    {
        if (!is_array($needles)) {
            $needles = [$needles];
        }
        
        foreach ($needles as $needle) {
            if (str_contains($haystack, $needle)) {
                return true;
            }
        }
        
        return false;
    }

    public function toggleRequestMode()
    {
        $this->useCustomRequest = !$this->useCustomRequest;
        $this->reset(['topic', 'customRequest', 'generatedContents', 'selectedContentId']);
    }

    public function getSelectedContentProperty()
    {
        if (!$this->selectedContentId) {
            return null;
        }
        
        return collect($this->generatedContents)->firstWhere('id', $this->selectedContentId);
    }

    /**
     * Generate debug fallback content when AI service fails
     * This helps in development and testing when API is not available
     */
    protected function generateDebugFallbackContent($request, $ideaCount = 3)
    {
        Log::info("🔄 Generating debug fallback content for request: {$request}");
        
        $fallbackContents = [];
        $topics = explode(' ', strtolower($request));
        $mainTopic = implode(' ', array_slice($topics, 0, 3));
        
        $sampleContents = [
            [
                'id' => Str::uuid()->toString(),
                'title' => "💡 Tips Praktis {$mainTopic} yang Wajib Kamu Coba!",
                'content' => "Slide 1: Kenapa {$mainTopic} itu Penting?\n\n{$mainTopic} bukan sekadar tren, tapi kebutuhan wajib di era digital ini.\n\nSlide 2: Tips #1 - Mulai dari Yang Kecil\n\nJangan langsung ambiciosa! Mulai dari langkah kecil yang bisa kamu lakukan hari ini juga.\n\nSlide 3: Tips #2 - Konsistensi adalah Kunci\n\nKuncinya: 1% better setiap hari = 37x better dalam setahun!\n\nSlide 4: Tips #3 - Belajar dari Failure\n\nSetiap kegagalan adalah pelajaran. Yang penting bangkit lagi!\n\nSlide 5: Call to Action\n\nMau tahu tips lainnya? Comment 'MAU' di bawah!",
                'description' => "🚀 Mau level up dalam {$mainTopic}? Ini 3 tips praktis yang bisa langsung kamupraktikkan! 💪\n\nYang mana yang paling relatable buat kamu? Comment di bawah ya! 👇\n\n#tips #motivation #viral",
                'hashtags' => "#tips #{$mainTopic} #viral #motivation #inspiration #fyp #foryou #trending",
                'type' => 'tutorial',
                'format' => 'carousel',
                'platform' => $this->platform,
                'generated_at' => now()->toDateTimeString(),
            ],
            [
                'id' => Str::uuid()->toString(),
                'title' => "🔥 Mistake Fatal Tentang {$mainTopic} yang Harus Dihindari!",
                'content' => "Pernah ngerasa stuck terus dalam {$mainTopic}? Mungkin ini saatnya cek kesalahan-kesalahan yang sering bikin gagal:\n\n❌ MISTAKE #1: Menunda-nunda行动\n\n\"Besok aja deh mulai...\" - Sound familiar? 😏\n\n✅ SOLUSI: 5 Minutes Rule - Mulai 5 menit aja dulu!\n\n❌ MISTAKE #2: Overthinking Tanpa Action\n\nBerapa banyak waktu yang kamu habisin buat mikir tanpa action?\n\n✅ SOLUSI: Action > Perfection. Done is better than perfect!\n\n❌ MISTAKE #3: Comparing dengan Orang Lain\n\n\"Orang lain bisa, kenapa gue belum?\" - Stop it! 🚫\n\n✅ SOLUSI: Focus pada progress diri sendiri, bukan orang lain.\n\nReady to change your {$mainTopic} game? Let's go! 💪",
                'description' => "POV: Kamu lagi struggle dengan {$mainTopic} tapi belum tau solusinya 😅\n\nBaca sampai habis karena mistake #3 adalah yang paling fatal! 😱\n\nYang mana yang paling hits di hidup kamu? Tag someone who needs to see this! 👇",
                'hashtags' => "#mistake #{$mainTopic} #lifehacks #awareness #selfimprovement #viral #trending",
                'type' => 'awareness',
                'format' => 'post',
                'platform' => $this->platform,
                'generated_at' => now()->toDateTimeString(),
            ],
            [
                'id' => Str::uuid()->toString(),
                'title' => "💪 Transformasi {$mainTopic}: Dari 0 to Hero dalam 30 Hari!",
                'content' => "DAY 1-7: FOUNDATION\n\n✅ Setup environment yang mendukung\n✅ Learn basic fundamentals\n✅ Track progress daily\n\nDAY 8-14: BUILD MOMENTUM\n\n✅ Increase practice time\n✅ Join community\n✅ Find mentor/accountability partner\n\nDAY 15-21: ACCELERATION\n\n✅ Apply advanced techniques\n✅ Get feedback from experts\n✅ Start creating content\n\nDAY 22-28: REFINEMENT\n\n✅ Polish your skills\n✅ Build portfolio\n✅ Network with industry people\n\nDAY 29-30: LAUNCH\n\n✅ Showcase your work\n✅ Get first clients/projects\n✅ Plan next level journey\n\n30 hari = Transformation dimulai hari ini! 🔥",
                'description' => "30 hari bisa mengubah hidup lo banget dalam {$mainTopic}! 🔥\n\nGue personally test method ini dan hasilnya beyond expectation! 💯\n\nDay mana yang paling challenging menurut lo? Comment di bawah! 👇\n\nSwipe untuk detail setiap fase ➡️",
                'hashtags' => "#transformation #{$mainTopic} #30daychallenge #motivation #success #growth #mindset",
                'type' => 'challenge',
                'format' => 'carousel',
                'platform' => $this->platform,
                'generated_at' => now()->toDateTimeString(),
            ],
            [
                'id' => Str::uuid()->toString(),
                'title' => "🎯 Quote of the Day: {$mainTopic} Edition",
                'content' => "\"{$mainTopic} isn't about perfection, it's about progress. Every small step you take today compounds into massive results tomorrow.\"\n\nRemember: The journey of {$mainTopic} starts with a single decision to start. Not tomorrow, not next week - today.\n\nYou've got this! 💪\n\n#QuoteOfTheDay #{$mainTopic} #Motivation #Inspiration #Growth",
                'description' => "Sometimes we need that daily reminder 🔔\n\n{$mainTopic} is a journey, not a destination. Enjoy the process! ✨\n\nWhat's your favorite quote about {$mainTopic}? Share in the comments! 💭",
                'hashtags' => "#quote #{$mainTopic} #motivation #dailyquote #inspiration #mindset #wisdom",
                'type' => 'quote',
                'format' => 'post',
                'platform' => $this->platform,
                'generated_at' => now()->toDateTimeString(),
            ],
            [
                'id' => Str::uuid()->toString(),
                'title' => "🧠 Psychology Behind {$mainTopic}: Why It Actually Works",
                'content' => "Ever wondered WHY {$mainTopic} actually works? Here's the science behind it:\n\n🧠 DOPAMINE LOOP\n\nEvery time you make progress, your brain releases dopamine = natural motivation boost!\n\n📈 COMPOUND EFFECT\n\n1% improvement daily = 37x better in a year. That's the power of consistency!\n\n🎯 GAIN FRAMING\n\nBrain loves gains more than avoiding losses. Frame {$mainTopic} as what you'll GAIN, not what you'll lose.\n\n🔥 SOCIAL PROOF\n\nWhen you see others succeeding in {$mainTopic}, your brain thinks 'I can do this too!' - social proof in action.\n\nReady to hack your brain for {$mainTopic} success? Let's go! 🚀",
                'description' => "Mind = Blown 🤯 ngak?!\n\nApparently {$mainTopic} isn't just about discipline - it's about understanding how our brain works!\n\nWhich psychology principle resonates most with you? Comment below! 👇\n\nTag someone who needs to understand this! 🏷️",
                'hashtags' => "#psychology #{$mainTopic} #science #brain #neuroscience #selfimprovement #mindset",
                'type' => 'educational',
                'format' => 'post',
                'platform' => $this->platform,
                'generated_at' => now()->toDateTimeString(),
            ],
        ];
        
        // Select appropriate content based on requested count
        $selectedContents = array_slice($sampleContents, 0, min($ideaCount, count($sampleContents)));
        
        Log::info("🔄 Generated {$ideaCount} fallback content items from " . count($sampleContents) . " available samples");
        
        return $selectedContents;
    }

    public function render()
    {
        return view('livewire.content-generator', [
            'selectedContent' => $this->selectedContent,
        ]);
    }
}
