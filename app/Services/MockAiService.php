<?php

namespace App\Services;

use Illuminate\Support\Str;

class MockAiService
{
    /**
     * Generate content variations based on topic and platform.
     * Returns format compatible with ContentGenerator expectations.
     *
     * @param string $topic
     * @param string $platform
     * @param int $ideaCount
     * @return array
     */
    public function generate(string $topic, string $platform, int $ideaCount = 3): array
    {
        $variations = [];

        // Template pool yang lebih besar dan spesifik untuk berbagai topik
        $templatePools = $this->getTopicSpecificTemplates($topic);
        
        // Generate sesuai dengan jumlah yang diminta
        for ($i = 0; $i < $ideaCount; $i++) {
            $templateIndex = $i % count($templatePools);
            $baseTemplate = $templatePools[$templateIndex];
            
            // Apply variations berdasarkan index untuk menghindari duplikasi
            $variationType = $i % 4; // 4 jenis variasi
            
            $content = $this->applyContentVariation($baseTemplate, $topic, $variationType, $i);
            
            $variations[] = [
                'id' => Str::uuid()->toString(),
                'title' => $content['title'],
                'hashtags' => $this->generateDynamicHashtags($topic, $platform, $i),
                'description' => $content['description'],
                'content' => $content['body'],
                'type' => $content['type'],
                'format' => $content['format'],
                'platform' => $platform,
                'generated_at' => now()->toDateTimeString(),
                'enhanced_metadata' => [
                    'generated_at' => now()->toDateTimeString(),
                    'uniqueness_score' => rand(80, 98),
                    'platform' => $platform,
                    'source' => 'mock_ai_service',
                    'keyword_match_score' => rand(85, 99),
                    'variation_type' => $variationType,
                    'template_index' => $templateIndex,
                    'content_complexity' => $this->calculateComplexity($content['body']),
                ]
            ];
        }

        return $variations;
    }

    /**
     * Get topic-specific templates based on the content topic
     */
    private function getTopicSpecificTemplates($topic)
    {
        $topicLower = strtolower($topic);
        
        // Template untuk topik beauty/skincare
        if (str_contains($topicLower, 'skincare') || str_contains($topicLower, 'beauty') || str_contains($topicLower, 'cosmetic')) {
            return [
                [
                    'title' => '5 Mistakes {topic} Newbies Often Make (Avoid These!)',
                    'body' => "🚨 SKINCARE ALERT! \n\nPernah coba {topic} dan gagal? You're not alone! \n\n❌ MISTAKE #1: Using too many products at once\n→ Start with basics: cleanser, moisturizer, sunscreen\n\n❌ MISTAKE #2: Skipping sunscreen\n→ UV damage = premature aging. Non-negotiable!\n\n❌ MISTAKE #3: Notpatch testing\n→ Always test new products on inner wrist first\n\n❌ MISTAKE #4: Over-exfoliating\n→ 2-3x per week max, or you'll damage your barrier\n\n❌ MISTAKE #5: Inconsistent routine\n→ Give products 4-6 weeks to show results\n\n💡 Pro tip: Simplicity > Complexity\n\n#SkincareTips #BeautyHacks",
                    'description' => '5 common {topic} mistakes yang bisa merusak kulit! Learn from others\' experiences.',
                    'type' => 'Education',
                    'format' => 'carousel'
                ],
                [
                    'title' => 'The Science Behind {topic}: What Really Works',
                    'body' => "🧪 THE REAL SCIENCE OF {topic}\n\nStop falling for marketing hype! Here\'s what actually works:\n\n✨ ACTIVE INGREDIENTS THAT WORK:\n• Vitamin C: Brightening & anti-aging\n• Retinol: Cell turnover & texture\n• Hyaluronic Acid: Hydration boost\n• Niacinamide: Pore refinement\n• Salicylic Acid: Acne treatment\n\n⚗️ HOW THEY WORK:\nVitamin C → Antioxidant protection\nRetinol → Stimulates collagen production\nHyaluronic Acid → Holds 1000x its weight in water\n\n⏰ TIMING MATTERS:\nMorning: Vitamin C + Sunscreen\nEvening: Retinol + Moisturizer\n\n#SkincareScience #EvidenceBased",
                    'description' => 'The real science behind {topic}. No more guesswork!',
                    'type' => 'Educational',
                    'format' => 'carousel'
                ],
                [
                    'title' => 'My {topic} Journey: Before & After 6 Months',
                    'body' => "📸 6 MONTHS OF {topic} - REAL RESULTS!\n\nBEFORE:\n😔 Dull, uneven skin tone\n😔 Frequent breakouts\n😔 Visible pores\n😔 Lack of confidence\n\nAFTER (6 months later):\n✨ Glowing, even complexion\n✨ Clear skin most days\n✨ Refined pores\n✨ Boosted confidence!\n\n💫 MY ROUTINE:\nAM: Gentle cleanser → Vitamin C → Moisturizer → SPF\nPM: Double cleanse → Retinol → Night cream\n\n🔄 PROGRESS TIMELINE:\nWeek 1-2: Initial purging (normal!)\nMonth 1: Skin starts adapting\nMonth 3: Noticeable improvements\nMonth 6: Full transformation!\n\n💪 Consistency is key. Don\'t give up!\n\n#SkincareJourney #Transformation",
                    'description' => 'My complete {topic} transformation in 6 months. Real photos, no filter!',
                    'type' => 'Transformation',
                    'format' => 'reels'
                ],
                [
                    'title' => '{topic} Budget vs Luxury: Which Actually Worth It?',
                    'body' => "💸 BUDGET VS LUXURY {topic}: The Real Deal\n\nLet\'s be honest - expensive doesn\'t always mean better!\n\n💰 BUDGET WINNERS (Under $20):\n• CeraVe Cleanser - $12\n• The Ordinary Niacinamide - $7\n• Neutrogena Sunscreen - $15\n\n💎 LUXURY WORTH THE MONEY (Over $50):\n• Drunk Elephant Vitamin C - $80\n• Skinceuticals Retinol - $85\n• La Mer Moisturizer - $350\n\n🏆 THE VERDICT:\n• 80% of results come from consistent routine\n• 20% from expensive products\n• Your skin type matters more than price\n\n💡 SMART SHOPPING TIPS:\n1. Start with drugstore options\n2. Invest in actives, not packaging\n3. Read ingredient lists, not ads\n\n#BudgetSkincare #ValueBeauty",
                    'description' => 'Budget vs luxury {topic} - which ones actually worth the money?',
                    'type' => 'Review',
                    'format' => 'carousel'
                ],
                [
                    'title' => 'Emergency {topic} Fixes: When You Need Quick Results',
                    'body' => "🚨 EMERGENCY {topic} FIXES!\n\nBig event in 24 hours? Here\'s your SOS guide:\n\n⚡ INSTANT FIXES (Work in hours):\n• Cold compress for inflammation\n• Hydrocolloid bandages for pimples\n• Brightening mask for dullness\n• Gentle exfoliation for texture\n\n🌟 QUICK WINS (Work in 1-2 days):\n• Hydrating sheet mask\n• Vitamin C serum\n• Proper moisturizing\n• Lots of water\n\n🏆 THE PREP PROTOCOL:\nDay -3: Start gentle routine\nDay -2: Hydrating mask\nDay -1: Light exfoliation\nDay 0: Minimal makeup, lots of SPF\n\n⚠️ AVOID:\n• New products (risk of reaction)\n• Over-exfoliation\n• Picking or squeezing\n\n💡 Remember: Prevention > Cure!\n\n#EmergencySkincare #QuickFix",
                    'description' => 'Emergency {topic} fixes for when you need results FAST!',
                    'type' => 'Tutorial',
                    'format' => 'carousel'
                ]
            ];
        }
        
        // Template untuk topik motivation/inspirational
        if (str_contains($topicLower, 'motivasi') || str_contains($topicLower, 'motivation') || str_contains($topicLower, 'inspirational')) {
            return [
                [
                    'title' => 'Daily {topic} Quotes That Changed My Life',
                    'body' => "💫 DAILY {topic} THAT CHANGED EVERYTHING\n\nThese quotes hit different when you need them most:\n\n🎯 \"Success is not final, failure is not fatal: it is the courage to continue that counts.\" - Winston Churchill\n\n🚀 \"Your limitation—it\'s only your imagination.\"\n\n💪 \"Push yourself, because no one else is going to do it for you.\"\n\n⭐ \"Great things never come from comfort zones.\"\n\n🔥 \"Dream it. Wish it. Do it.\"\n\n🌟 \"Don\'t stop when you\'re tired. Stop when you\'re done.\"\n\n💯 \"Wake up with determination. Go to bed with satisfaction.\"\n\n💡 Which quote resonates with you the most?\n\nSave this for your tough days! 📌\n\n#MotivationDaily #InspirationalQuotes",
                    'description' => 'Daily {topic} quotes yang benar-benar mengubah perspective hidup saya.',
                    'type' => 'Inspirational',
                    'format' => 'carousel'
                ],
                [
                    'title' => 'The Science of {topic}: Why Your Brain Needs It',
                    'body' => "🧠 THE SCIENCE BEHIND {topic}\n\nHere\'s why your brain CRAVES motivation:\n\n🔬 NEUROLOGICAL FACTS:\n• Dopamine release = pleasure & reward\n• Visualization activates same brain regions as actual achievement\n• Positive self-talk rewires neural pathways\n• Gratitude practice increases happiness by 25%\n\n⚡ MOTIVATION HACKS:\n1. Write down 3 wins every night\n2. Visualize your goals for 5 minutes daily\n3. Surround yourself with positive people\n4. Celebrate small victories\n5. Create a vision board\n\n🎯 THE MOTIVATION CYCLE:\nSmall action → Small win → Confidence boost → Bigger action → Bigger win\n\n💡 Pro tip: Motivation follows action, not the other way around!\n\n#MotivationScience #BrainHacks",
                    'description' => 'The real science behind {topic} and why your brain needs it daily.',
                    'type' => 'Educational',
                    'format' => 'carousel'
                ],
                [
                    'title' => 'My {topic} Routine: How I Stay Inspired Every Day',
                    'body' => "📅 MY DAILY {topic} ROUTINE\n\nThis is how I maintain motivation even on the worst days:\n\n🌅 MORNING RITUAL (10 minutes):\n• Write 3 things I\'m grateful for\n• Read one inspirational quote\n• Set one main intention for the day\n• Look at my vision board\n\n📱 THROUGHOUT THE DAY:\n• Listen to motivational podcasts during commute\n• Follow positive accounts on social media\n• Take breaks to appreciate small wins\n• Journal about progress\n\n🌙 EVENING WIND-DOWN:\n• Reflect on what went well\n• Plan tomorrow\'s first step\n• Read success stories\n• Practice positive affirmations\n\n💪 RESULTS:\n✅ 90% fewer \"off days\"\n✅ Increased productivity\n✅ Better mood overall\n✅ Clearer goals\n\nWhat\'s your motivation routine? Share below! 👇\n\n#MotivationRoutine #DailyHabits",
                    'description' => 'My complete {topic} routine untuk stay inspired setiap hari, even pada hari-hari berat.',
                    'type' => 'Lifestyle',
                    'format' => 'carousel'
                ]
            ];
        }
        
        // Template untuk topik cooking/food
        if (str_contains($topicLower, 'cooking') || str_contains($topicLower, 'masak') || str_contains($topicLower, 'recipe') || str_contains($topicLower, 'makanan')) {
            return [
                [
                    'title' => '5-Ingredient {topic} That Anyone Can Make',
                    'body' => "🍳 5-INGREDIENT {topic} - PERFECT FOR BEGINNERS!\n\nNo complicated ingredients, no fancy equipment needed!\n\n📝 INGREDIENTS:\n• 2 cups flour\n• 1 egg\n• 1 cup milk\n• 2 tbsp sugar\n• 1 tsp baking powder\n\n👩‍🍳 STEPS:\n1. Mix dry ingredients in bowl\n2. Whisk egg and milk separately\n3. Combine wet and dry ingredients\n4. Mix until just combined (don\'t overmix!)\n5. Cook on medium heat for 2-3 min per side\n\n⏱️ TOTAL TIME: 15 minutes\n💰 COST: Under $5\n👥 SERVES: 4 people\n\n🔥 PRO TIPS:\n• Don\'t overmix the batter\n• Use medium heat for even cooking\n• Test with a small amount first\n\nPerfect for breakfast or dessert! 🥞\n\n#EasyCooking #5IngredientMeals",
                    'description' => 'Super easy 5-ingredient {topic} yang bisa dibuat siapa saja, bahkan pemula!',
                    'type' => 'Tutorial',
                    'format' => 'carousel'
                ],
                [
                    'title' => 'Meal Prep {topic}: 1 Hour, 5 Meals',
                    'body' => "🕐 1 HOUR MEAL PREP - 5 {topic} MEALS!\n\nPerfect for busy weekdays when you don\'t want to cook:\n\n📦 MEAL 1: Breakfast prep\n• Overnight oats with berries\n• Prep time: 5 minutes\n\n🍱 MEAL 2: Lunch box\n• Rice with grilled vegetables\n• Prep time: 15 minutes\n\n🍲 MEAL 3: Quick dinner\n• One-pot pasta\n• Prep time: 20 minutes\n\n🥗 MEAL 4: Healthy snack\n• Energy balls\n• Prep time: 10 minutes\n\n🍰 MEAL 5: Dessert prep\n• No-bake treats\n• Prep time: 10 minutes\n\n⏰ TIMING:\n• Start with longest prep time first\n• Use timer for each task\n• Batch cook similar ingredients\n\n💡 STORAGE TIPS:\n• Glass containers for freshness\n• Label with dates\n• Cool completely before storing\n\n#MealPrep #BatchCooking",
                    'description' => 'Efficient 1-hour meal prep dengan 5 different {topic} ideas yang simpel dan lezat!',
                    'type' => 'Tutorial',
                    'format' => 'carousel'
                ],
                [
                    'title' => '{topic} Mistakes That Make Food Taste Bad',
                    'body' => "❌ COMMON {topic} MISTAKES RUINING YOUR FOOD!\n\nAvoid these mistakes and level up your cooking:\n\n🚫 MISTAKE #1: Not tasting as you go\n→ Always taste and adjust seasoning\n\n🚫 MISTAKE #2: Overcrowding the pan\n→ Cook in batches for better browning\n\n🚫 MISTAKE #3: Not letting meat rest\n→ Rest meat 5-10 minutes before cutting\n\n🚫 MISTAKE #4: Using cold ingredients\n→ Room temp ingredients mix better\n\n🚫 MISTAKE #5: Not reading recipe completely\n→ Read through entire recipe first!\n\n🚫 MISTAKE #6: Cutting ingredients unevenly\n→ Consistent sizes = even cooking\n\n🚫 MISTAKE #7: Ignoring cooking times\n→ Set timers, don\'t guess!\n\n✅ QUICK FIXES:\n• Season at each step\n• Prep all ingredients first\n• Use quality tools\n• Practice makes perfect\n\n#CookingMistakes #CookingTips",
                    'description' => '7 common {topic} mistakes yang membuat makanan terasa tidak enak. Learn dan avoid these!',
                    'type' => 'Education',
                    'format' => 'carousel'
                ]
            ];
        }
        
        // Template untuk topik productivity/work
        if (str_contains($topicLower, 'produktivitas') || str_contains($topicLower, 'productivity') || str_contains($topicLower, 'work') || str_contains($topicLower, 'kerja')) {
            return [
                [
                    'title' => 'My {topic} System: How I Get 10x More Done',
                    'body' => "⚡ MY {topic} SYSTEM - 10X MORE PRODUCTIVE!\n\nThis system transformed how I approach work and life:\n\n📋 THE FRAMEWORK:\n1. PLAN: Sunday evening planning session\n2. PRIORITIZE: Use Eisenhower Matrix\n3. EXECUTE: Time-blocking technique\n4. REVIEW: Daily and weekly reviews\n\n🗓️ DAILY STRUCTURE:\n6:00 AM - Morning routine\n7:00 AM - Deep work (2 hours)\n9:00 AM - Admin tasks\n10:00 AM - Meetings\n12:00 PM - Lunch break\n1:00 PM - Creative work\n3:00 PM - Communication\n4:00 PM - Planning tomorrow\n\n🎯 PRODUCTIVITY HACKS:\n• 2-minute rule: If it takes <2 min, do it now\n• Batch similar tasks together\n• Use the Pomodoro Technique\n• Eliminate decision fatigue\n• Plan tomorrow before bed\n\n📊 RESULTS:\n✅ 40% more tasks completed\n✅ Less stress and overwhelm\n✅ More time for personal life\n✅ Better work quality\n\n#ProductivityHacks #WorkSmarter",
                    'description' => 'My complete {topic} system yang membuat saya 10x lebih produktif dengan less stress.',
                    'type' => 'Tutorial',
                    'format' => 'carousel'
                ],
                [
                    'title' => 'Energy Management: The Secret to Sustained {topic}',
                    'body' => "⚡ ENERGY MANAGEMENT = SUSTAINED {topic}\n\nStop trying to manage time - manage energy instead!\n\n🔋 ENERGY TYPES:\n• Physical: Sleep, nutrition, exercise\n• Emotional: Relationships, mood\n• Mental: Focus, creativity\n• Spiritual: Purpose, values\n\n⏰ ENERGY MAPPING:\n6-9 AM: High physical & mental energy\n9-12 PM: Peak mental performance\n12-2 PM: Post-lunch dip (admin tasks)\n2-5 PM: Creative & analytical work\n5-7 PM: Wind-down activities\n\n🔄 ENERGY OPTIMIZATION:\n• Schedule difficult tasks during peak energy\n• Take breaks every 90 minutes\n• Move your body every hour\n• Hydrate consistently\n• Practice gratitude daily\n\n⚡ ENERGY BOOSTERS:\n• Cold shower (increases dopamine)\n• 20-minute power nap\n• 5-minute meditation\n• Healthy snacks\n• Short walk outside\n\n💡 Remember: You can\'t manage time, but you CAN manage energy!\n\n#EnergyManagement #SustainableProductivity",
                    'description' => 'The real secret to sustained {productivity} - energy management, not time management.',
                    'type' => 'Educational',
                    'format' => 'carousel'
                ],
                [
                    'title' => 'Focus Technique: How I Eliminate Distractions',
                    'body' => "🎯 ULTIMATE FOCUS TECHNIQUE - NO MORE DISTRACTIONS!\n\nHere\'s how I maintain laser focus for hours:\n\n📱 DIGITAL DETOX:\n• Phone on airplane mode\n• Website blockers activated\n• Email notifications off\n• Slack/Teams status: Do Not Disturb\n\n🧠 MENTAL CLEARING:\n• Clear desk = clear mind\n• Write down distracting thoughts\n• Set intention for the session\n• Use visualization technique\n\n⏰ TIME TECHNIQUES:\n• Pomodoro: 25 min work + 5 min break\n• Time blocking: Calendar for everything\n• Batch processing: Similar tasks together\n• Deep work sessions: 90-120 minutes\n\n🎧 FOCUS ENVIRONMENT:\n• Noise-canceling headphones\n• Classical music or nature sounds\n• Consistent workspace\n• Good lighting and temperature\n\n📈 FOCUS METRICS:\nTrack your deep work hours weekly\nAim for 2-4 hours per day\nCelebrate progress, not perfection\n\n💪 FOCUS MUSCLE:\nLike any muscle, focus gets stronger with practice!\n\n#FocusTechniques #DeepWork",
                    'description' => 'Ultimate focus technique yang membantu eliminate distractions dan maintain laser focus.',
                    'type' => 'Tutorial',
                    'format' => 'carousel'
                ]
            ];
        }
        
        // Template default untuk topik lainnya
        return [
            [
                'title' => 'The Ultimate Guide to {topic}: Everything You Need to Know',
                'body' => "📚 THE ULTIMATE {topic} GUIDE\n\nYour complete roadmap to mastering {topic}:\n\n🎯 GETTING STARTED:\n• Understand the fundamentals\n• Identify your goals\n• Create a learning plan\n• Gather necessary resources\n\n📖 LEARNING PHASES:\nPhase 1: Foundation (Weeks 1-4)\n• Master basic concepts\n• Practice daily\n• Join communities\n\nPhase 2: Application (Weeks 5-8)\n• Apply knowledge practically\n• Seek feedback\n• Refine techniques\n\nPhase 3: Mastery (Weeks 9-12)\n• Advanced techniques\n• Teach others\n• Stay updated\n\n🔑 KEY PRINCIPLES:\n• Consistency over intensity\n• Progress over perfection\n• Learning from failures\n• Celebrate small wins\n\n📈 MEASURING SUCCESS:\n• Set measurable goals\n• Track progress regularly\n• Adjust strategies as needed\n• Stay motivated\n\n💡 Pro tip: Start small, think big, move fast!\n\n#TopicGuide #Learning",
                'description' => 'Complete guide to {topic} - everything you need to know untuk start your journey.',
                'type' => 'Educational',
                'format' => 'carousel'
            ],
            [
                'title' => 'Common {topic} Mistakes and How to Avoid Them',
                'body' => "⚠️ COMMON {topic} MISTAKES - AVOID THESE!\n\nLearn from others\' mistakes and fast-track your success:\n\n❌ MISTAKE #1: No clear goals\n→ Solution: Set specific, measurable objectives\n\n❌ MISTAKE #2: Inconsistent practice\n→ Solution: Create a schedule and stick to it\n\n❌ MISTAKE #3: Skipping fundamentals\n→ Solution: Master basics before advanced\n\n❌ MISTAKE #4: Not seeking help\n→ Solution: Join communities, find mentors\n\n❌ MISTAKE #5: Comparing to others\n→ Solution: Focus on your own progress\n\n❌ MISTAKE #6: Giving up too early\n→ Solution: Remember why you started\n\n✅ SUCCESS TIPS:\n• Start with why\n• Embrace the process\n• Learn from failures\n• Stay patient and persistent\n• Celebrate progress\n\n💪 Remember: Every expert was once a beginner!\n\n#CommonMistakes #SuccessTips",
                'description' => 'Most common {topic} mistakes yang bisa hinder progress Anda. Learn how to avoid them!',
                'type' => 'Education',
                'format' => 'carousel'
            ],
            [
                'title' => 'My {topic} Journey: 30-Day Challenge Results',
                'body' => "📅 30-DAY {topic} CHALLENGE - REAL RESULTS!\n\nWhat I learned from committing to 30 days of {topic}:\n\n📊 CHALLENGE RULES:\n• Practice {topic} for 30 minutes daily\n• Document progress daily\n• Share weekly updates\n• No skipping days\n\n📈 WEEK-BY-WEEK PROGRESS:\nWeek 1: Learning basics, feeling overwhelmed\nWeek 2: Starting to understand patterns\nWeek 3: Building confidence, seeing progress\nWeek 4: Mastering techniques, feeling proud!\n\n🎯 KEY INSIGHTS:\n• Consistency beats perfection\n• Small daily actions compound\n• Progress isn\'t always linear\n• Community support is crucial\n• Mistakes are learning opportunities\n\n🏆 FINAL RESULTS:\n• 300% improvement in skills\n• Increased confidence\n• New habits formed\n• Network expanded\n• Personal growth achieved\n\n💡 WHAT I\'D DO DIFFERENTLY:\n• Start with smaller chunks\n• Focus on fundamentals more\n• Track metrics from day 1\n• Celebrate small wins more\n\nAre you ready for your 30-day challenge? 🚀\n\n#ChallengeResults #30DayChallenge",
                'description' => 'My complete 30-day {topic} challenge journey dengan real results dan lessons learned.',
                'type' => 'Challenge',
                'format' => 'carousel'
            ],
            [
                'title' => '{topic} Hacks That Will Blow Your Mind',
                'body' => "🧠 MIND-BLOWING {topic} HACKS!\n\nThese hacks will change how you approach {topic}:\n\n💡 HACK #1: The 80/20 Rule\n• 80% of results come from 20% of efforts\n• Identify and focus on high-impact activities\n• Eliminate or delegate low-value tasks\n\n⚡ HACK #2: Time Stacking\n• Combine {topic} with existing habits\n• Listen to podcasts while exercising\n• Practice during commute or waiting time\n\n🎯 HACK #3: Environment Design\n• Remove friction from starting\n• Make good choices easier\n• Set up systems for success\n\n🔄 HACK #4: Progressive Overload\n• Gradually increase difficulty\n• Challenge yourself incrementally\n• Track improvement over time\n\n🧘 HACK #5: Mental Models\n• Learn underlying principles\n• Apply across different situations\n• Build pattern recognition\n\n🚀 BONUS HACKS:\n• Use the Feynman Technique\n• Apply spaced repetition\n• Leverage peer learning\n• Focus on process over outcome\n• Embrace the power of \"yet\"\n\n💪 Try one hack this week and watch your progress explode!\n\n#LifeHacks #ProductivityHacks",
                'description' => 'Mind-blowing {topic} hacks yang akan completely transform how you approach learning dan practice.',
                'type' => 'Tips',
                'format' => 'carousel'
            ],
            [
                'title' => 'Before & After: How {topic} Changed My Life',
                'body' => "🌟 BEFORE & AFTER: {topic} TRANSFORMATION\n\nHere\'s how {topic} completely changed my life:\n\n😔 BEFORE (6 months ago):\n• Struggled with daily challenges\n• Lacked direction and purpose\n• Felt stuck in routines\n• Low energy and motivation\n• Limited growth mindset\n\n✨ AFTER (Today):\n• Confident in facing challenges\n• Clear vision and goals\n• Excited about possibilities\n• High energy and enthusiasm\n• Growth-oriented mindset\n\n🔄 THE TRANSFORMATION PROCESS:\nMonth 1: Started learning basics\nMonth 2: Developed consistent practice\nMonth 3: Applied knowledge practically\nMonth 4: Saw first meaningful results\nMonth 5: Built confidence and skills\nMonth 6: Full transformation achieved\n\n💪 KEY CHANGES:\n• Daily habits transformed\n• Mindset shifted completely\n• Skills improved dramatically\n• Network expanded significantly\n• Opportunities increased\n\n🎯 WHAT MADE THE DIFFERENCE:\n• Consistent daily practice\n• Learning from failures\n• Seeking mentorship\n• Staying patient with process\n• Celebrating small wins\n\n💡 If you\'re considering starting {topic}, my advice: START NOW!\n\n#Transformation #LifeChange",
                'description' => 'My complete before & after transformation story - how {topic} changed everything about my life.',
                'type' => 'Transformation',
                'format' => 'reels'
            ]
        ];
    }

    /**
     * Apply content variation based on type and index
     */
    private function applyContentVariation($template, $topic, $variationType, $index)
    {
        $title = $template['title'];
        $body = $template['body'];
        $description = $template['description'];
        
        // Replace {topic} placeholder with actual topic
        $title = str_replace('{topic}', $topic, $title);
        $body = str_replace('{topic}', $topic, $body);
        $description = str_replace('{topic}', $topic, $description);
        
        // Apply different variations based on type
        switch ($variationType) {
            case 0:
                // Standard version
                break;
            case 1:
                // Add emoji emphasis and more details
                $body .= "\n\n🔥 PRO TIP: " . $this->generateProTip($topic);
                break;
            case 2:
                // Add statistics and data
                $body .= "\n\n📊 DID YOU KNOW? " . $this->generateStat($topic);
                break;
            case 3:
                // Add call to action
                $body .= "\n\n💪 READY TO START? Comment below with your biggest challenge!";
                break;
        }
        
        return [
            'title' => $title,
            'body' => $body,
            'description' => $description,
            'type' => $template['type'],
            'format' => $template['format']
        ];
    }

    /**
     * Generate dynamic hashtags based on topic and platform
     */
    private function generateDynamicHashtags($topic, $platform, $index)
    {
        $topicWords = explode(' ', strtolower($topic));
        $topicTags = array_map(function($word) {
            return '#' . strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $word));
        }, $topicWords);
        
        $platformTags = $platform === 'tiktok' 
            ? ['#fyp', '#tiktok', '#trending', '#viral']
            : ['#instagram', '#reels', '#explore', '#discover'];
            
        $universalTags = ['#tips', '#tutorial', '#learn', '#growth'];
        
        $allTags = array_merge($topicTags, $platformTags, $universalTags);
        shuffle($allTags);
        
        return implode(' ', array_slice($allTags, 0, 8));
    }

    /**
     * Generate pro tips based on topic
     */
    private function generateProTip($topic)
    {
        $tips = [
            "Start with basics and build gradually - mastery takes time!",
            "Consistency beats perfection every single time.",
            "Join communities and learn from others' experiences.",
            "Document your journey - progress tracking is crucial.",
            "Don't compare your chapter 1 to someone else's chapter 20.",
            "Embrace failures as learning opportunities, not setbacks.",
            "Quality practice trumps quantity every time.",
            "The best time to start was yesterday, the second best time is now!"
        ];
        
        return $tips[array_rand($tips)];
    }

    /**
     * Generate statistics based on topic
     */
    private function generateStat($topic)
    {
        $stats = [
            "People who practice consistently are 85% more likely to achieve their goals.",
            "It takes an average of 21 days to form a new habit.",
            "95% of successful people have a mentor or coach.",
            "Learning new skills can increase your income potential by 25-40%.",
            "People with clear goals are 42% more likely to achieve them.",
            "Regular practice can improve your abilities by up to 300%.",
            "90% of peak performers have a morning routine.",
            "Setting specific deadlines increases completion rate by 80%."
        ];
        
        return $stats[array_rand($stats)];
    }

    /**
     * Calculate content complexity score
     */
    private function calculateComplexity($content)
    {
        $wordCount = str_word_count($content);
        $sentenceCount = preg_match_all('/[.!?]+/', $content);
        
        if ($wordCount < 100) return 'simple';
        if ($wordCount < 200) return 'medium';
        return 'complex';
    }

    /**
     * Backward compatibility method
     */
    public function generateLegacy(string $topic, string $platform): array
    {
        return $this->generate($topic, $platform, 3);
    }
}
