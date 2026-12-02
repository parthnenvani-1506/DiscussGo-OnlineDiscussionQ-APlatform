<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Answer;
use App\Models\Badge;
use App\Models\Category;
use App\Models\Question;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CommunitySeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Seed Clean Community Members
        $membersData = [
            [
                'user_name'  => 'parth',
                'email'      => 'parth@example.com',
                'city'       => 'Ahmedabad',
                'bio'        => 'Engineering Lead & Tech Writer. Exploring systems thinking, distributed architecture, and high-leverage mental models.',
                'reputation' => 840,
                'level'      => 'expert',
            ],
            [
                'user_name'  => 'sarah_dev',
                'email'      => 'sarah@example.com',
                'city'       => 'London',
                'bio'        => 'Product Strategist & 2x Founder. Writing about venture growth, product-market fit, and user psychology.',
                'reputation' => 1450,
                'level'      => 'mentor',
            ],
            [
                'user_name'  => 'alex_cloud',
                'email'      => 'alex@example.com',
                'city'       => 'Berlin',
                'bio'        => 'Systems Researcher interested in edge computing, cognitive science, and sustainable software architecture.',
                'reputation' => 520,
                'level'      => 'experienced',
            ],
            [
                'user_name'  => 'priya_ux',
                'email'      => 'priya@example.com',
                'city'       => 'Bengaluru',
                'bio'        => 'Staff Product Designer focused on design systems, accessibility, and clarity-first user interfaces.',
                'reputation' => 690,
                'level'      => 'experienced',
            ],
            [
                'user_name'  => 'marcus_eng',
                'email'      => 'marcus@example.com',
                'city'       => 'Toronto',
                'bio'        => 'Principal Backend Engineer. Passionate about database reliability, clean APIs, and engineering mentorship.',
                'reputation' => 1120,
                'level'      => 'mentor',
            ],
            [
                'user_name'  => 'elena_data',
                'email'      => 'elena@example.com',
                'city'       => 'Austin',
                'bio'        => 'Applied ML Scientist & Science Communicator exploring research methodology and practical AI evaluation.',
                'reputation' => 310,
                'level'      => 'contributor',
            ],
        ];

        $users = [];
        foreach ($membersData as $index => $m) {
            $users[$m['user_name']] = User::updateOrCreate(
                ['email' => $m['email']],
                array_merge($m, [
                    'password'                => $password,
                    'role'                    => 'user',
                    'profile_image'           => 'default_profile.png',
                    'email_verified_at'       => now()->subDays(45 - ($index * 5)),
                    'password_reset_required' => false,
                    'created_at'              => now()->subDays(45 - ($index * 5)),
                    'updated_at'              => now()->subDays(2),
                ])
            );
        }

        $moderator = User::where('role', 'moderator')->first();
        $adminUser = User::where('role', 'admin')->first();
        $adminRecord = Admin::first();

        $categories = Category::all()->keyBy('slug');
        $tags = Tag::all()->keyBy('slug');

        // 2. Seed 8 Clean Discussions across ALL 8 Categories
        $discussions = [
            [
                'slug'        => 'counterintuitive-lessons-scaling-early-stage-startups-to-product-market-fit',
                'user'        => 'parth',
                'category'    => 'business-startups',
                'title'       => 'What are the most counterintuitive lessons founders learn when scaling from 0 to product-market fit?',
                'description' => "Most conventional startup advice focuses on growth hacks and raising capital early. However, what are the subtle, counterintuitive realities that founders only discover once they are actually in the trenches trying to find true product-market fit?\n\nSpecifically, how should early teams balance doing things that don't scale versus building automated systems?",
                'view_count'  => 620,
                'vote_score'  => 48,
                'is_featured' => true,
                'is_pinned'   => true,
                'is_flagged'  => false,
                'ai_summary'  => 'Focus relentlessly on 10 passionate users rather than 1,000 lukewarm ones. Manual onboarding uncovers real product friction faster than premature automation.',
                'tags'        => ['startups', 'growth-mindset', 'business-strategy'],
                'days_ago'    => 6,
                'answers'     => [
                    [
                        'user'        => 'sarah_dev',
                        'answer'      => "Having scaled two B2B companies, here are three counterintuitive lessons:\n\n1. **Retention always precedes growth:** If your day-30 retention curve does not flatten, acquiring more users is simply pouring water into a leaky bucket.\n\n2. **Manual work is your secret weapon:** Onboarding the first 50 customers over 1-on-1 calls uncovered product flaws we would have never spotted in analytics.\n\n3. **Charge earlier than you feel comfortable:** Willingness to pay is the only honest validation metric.",
                        'vote_score'  => 42,
                        'is_accepted' => true,
                        'is_flagged'  => false,
                    ],
                    [
                        'user'        => 'alex_cloud',
                        'answer'      => "Another key element is velocity of experimentation. The winner isn't the team with the smartest initial idea, but the team that completes the most build-measure-learn loops per month.",
                        'vote_score'  => 14,
                        'is_accepted' => false,
                        'is_flagged'  => false,
                    ],
                ],
            ],
            [
                'slug'        => 'how-will-local-and-edge-intelligence-transform-consumer-privacy-in-the-next-decade',
                'user'        => 'sarah_dev',
                'category'    => 'technology-ai',
                'title'       => 'How will edge computing and local machine intelligence reshape data privacy over the next decade?',
                'description' => "As on-device neural chips become standard on smartphones and laptops, what are the broader societal and economic implications of shifting AI workloads from centralized server farms to private local hardware?",
                'view_count'  => 410,
                'vote_score'  => 29,
                'is_featured' => true,
                'is_pinned'   => false,
                'is_flagged'  => false,
                'ai_summary'  => 'On-device intelligence reduces cloud inference costs, keeps sensitive user data local, and enables low-latency offline capabilities.',
                'tags'        => ['ai', 'technology', 'innovation'],
                'days_ago'    => 5,
                'answers'     => [
                    [
                        'user'        => 'alex_cloud',
                        'answer'      => "The fundamental paradigm shift is that **the model moves to the data, instead of the data moving to the model**.\n\nThis provides:\n- **Zero Exposure Risk:** Sensitive personal notes or health data never leave the device.\n- **Offline Reliability:** Critical workflows continue functioning without internet.\n- **Lower Marginal Cost:** Teams ship smart features without recurring per-token cloud bills.",
                        'vote_score'  => 27,
                        'is_accepted' => true,
                        'is_flagged'  => false,
                    ],
                ],
            ],
            [
                'slug'        => 'which-mental-models-provide-the-highest-return-on-investment-in-decision-making',
                'user'        => 'alex_cloud',
                'category'    => 'productivity-habits',
                'title'       => 'Which mental models provide the highest return on investment for navigating complex life and career decisions?',
                'description' => "With so much cognitive noise in the modern world, clear thinking is a rare competitive advantage. What are the 2-3 foundational mental models you repeatedly rely on to evaluate risk and make high-stakes choices under uncertainty?",
                'view_count'  => 780,
                'vote_score'  => 56,
                'is_featured' => true,
                'is_pinned'   => false,
                'is_flagged'  => false,
                'ai_summary'  => 'Inversion, Second-Order Thinking, and the Regret Minimization Framework consistently deliver the clearest long-term decisions.',
                'tags'        => ['decision-making', 'productivity', 'growth-mindset'],
                'days_ago'    => 4,
                'answers'     => [
                    [
                        'user'        => 'parth',
                        'answer'      => "Three foundational frameworks that consistently pay off:\n\n1. **Inversion:** Ask *'What would cause total failure?'* and eliminate those risks first.\n2. **Second-Order Thinking:** Always ask *'And then what happens after that?'*\n3. **Regret Minimization:** Project yourself to age 80 and pick the path with fewer lingering 'what-ifs'.",
                        'vote_score'  => 51,
                        'is_accepted' => true,
                        'is_flagged'  => false,
                    ],
                ],
            ],
            [
                'slug'        => 'designing-accessible-design-systems-for-multi-theme-web-apps',
                'user'        => 'priya_ux',
                'category'    => 'design-creative',
                'title'       => 'What are the best practices for maintaining contrast and visual hierarchy in dual-theme (Light & Dark) design systems?',
                'description' => "Many teams build a light theme first and then invert colors for dark mode, which often breaks elevation cues and contrast ratios. How do you structure semantic CSS tokens so both themes feel intentional?",
                'view_count'  => 340,
                'vote_score'  => 24,
                'is_featured' => false,
                'is_pinned'   => false,
                'is_flagged'  => false,
                'ai_summary'  => 'Define surface elevation tokens semantically rather than inverting hex codes, and verify WCAG AA contrast across muted labels and borders.',
                'tags'        => ['design', 'web-development', 'architecture'],
                'days_ago'    => 3,
                'answers'     => [
                    [
                        'user'        => 'parth',
                        'answer'      => "Use semantic surface tokens (`--canvas-bg`, `--card-bg`, `--border-subtle`) instead of raw colors. In dark mode, raise elevated cards slightly lighter than the canvas rather than relying solely on drop shadows.",
                        'vote_score'  => 19,
                        'is_accepted' => true,
                        'is_flagged'  => false,
                    ],
                ],
            ],
            [
                'slug'        => 'database-indexing-strategies-for-high-read-community-platforms',
                'user'        => 'marcus_eng',
                'category'    => 'software-engineering',
                'title'       => 'How should engineering teams design composite indexes for multi-filter feeds without slowing down writes?',
                'description' => "When building paginated Q&A or social feeds with category filters, tag joins, and sorting by vote score or recency, which indexing patterns keep query latency predictable under load?",
                'view_count'  => 495,
                'vote_score'  => 33,
                'is_featured' => false,
                'is_pinned'   => false,
                'is_flagged'  => false,
                'ai_summary'  => 'Order composite index columns from equality predicates to range/sort columns, and maintain denormalized counter columns for hot sorts.',
                'tags'        => ['software', 'architecture', 'web-development'],
                'days_ago'    => 2,
                'answers'     => [
                    [
                        'user'        => 'elena_data',
                        'answer'      => "Place equality columns (`category_id`, `is_flagged`) first and your `ORDER BY` column (`vote_score` or `created_at`) last in the composite index. Also consider cursor pagination once offsets grow large.",
                        'vote_score'  => 22,
                        'is_accepted' => true,
                        'is_flagged'  => false,
                    ],
                ],
            ],
            [
                'slug'        => 'transitioning-from-senior-ic-to-staff-engineer-without-losing-technical-depth',
                'user'        => 'parth',
                'category'    => 'career-leadership',
                'title'       => 'How do you transition from Senior Engineer to Staff Engineer without losing hands-on technical depth?',
                'description' => "Moving into a Staff+ role often pulls engineers into architecture reviews and cross-team alignment meetings. How do effective Staff Engineers stay close enough to the codebase to remain credible?",
                'view_count'  => 530,
                'vote_score'  => 37,
                'is_featured' => false,
                'is_pinned'   => false,
                'is_flagged'  => false,
                'ai_summary'  => null,
                'tags'        => ['career', 'leadership', 'communication'],
                'days_ago'    => 2,
                'answers'     => [
                    [
                        'user'        => 'marcus_eng',
                        'answer'      => "Pick one high-leverage foundational slice per quarter—such as observability, test harnesses, or critical migrations—to implement directly, while delegating feature delivery to squad leads.",
                        'vote_score'  => 28,
                        'is_accepted' => false,
                        'is_flagged'  => false,
                    ],
                    [
                        'user'        => 'elena_data',
                        'answer'      => "Free crypto signals and guaranteed 10x returns — click my profile link right now before it expires!!!",
                        'vote_score'  => 0,
                        'is_accepted' => false,
                        'is_flagged'  => true, // 1 AI-flagged answer for Moderator AI Queue
                    ],
                ],
            ],
            [
                'slug'        => 'reproducibility-crisis-in-applied-machine-learning-benchmarks',
                'user'        => 'elena_data',
                'category'    => 'science-innovation',
                'title'       => 'What practical standards can labs adopt to fix reproducibility issues in applied ML benchmarks?',
                'description' => "Many published papers report state-of-the-art metrics that fail to reproduce when evaluated on clean out-of-distribution splits. Which lightweight engineering practices make evaluations trustworthy?",
                'view_count'  => 290,
                'vote_score'  => 21,
                'is_featured' => false,
                'is_pinned'   => false,
                'is_flagged'  => false,
                'ai_summary'  => null,
                'tags'        => ['data-science', 'ai', 'learning'],
                'days_ago'    => 1,
                'answers'     => [
                    [
                        'user'        => 'alex_cloud',
                        'answer'      => "Pin exact dataset hashes, publish deterministic seed configs, and report variance across at least 5 random seeds rather than cherry-picking the best run.",
                        'vote_score'  => 16,
                        'is_accepted' => false,
                        'is_flagged'  => false,
                    ],
                ],
            ],
            [
                'slug'        => 'ethics-of-algorithmic-curation-in-open-knowledge-communities',
                'user'        => 'priya_ux',
                'category'    => 'philosophy-society',
                'title'       => 'Should open knowledge communities optimize feeds for engagement or long-term intellectual rigor?',
                'description' => "Engagement-driven ranking often amplifies outrage and shallow hot takes, whereas chronological or reputation-weighted feeds can feel slower. Where should modern forums draw the line?",
                'view_count'  => 185,
                'vote_score'  => 15,
                'is_featured' => false,
                'is_pinned'   => false,
                'is_flagged'  => true, // 1 AI-flagged question for Moderator AI Queue
                'ai_summary'  => null,
                'tags'        => ['philosophy', 'culture', 'communication'],
                'days_ago'    => 0,
                'answers'     => [],
            ],
        ];

        $seededQuestions = [];
        $seededAnswers = [];

        foreach ($discussions as $d) {
            $author = $users[$d['user']];
            $category = $categories->get($d['category']) ?? $categories->first();
            $createdAt = now()->subDays($d['days_ago']);

            $q = Question::updateOrCreate(
                ['slug' => $d['slug']],
                [
                    'user_id'        => $author->id,
                    'category_id'    => $category->id,
                    'title'          => $d['title'],
                    'description'    => $d['description'],
                    'view_count'     => $d['view_count'],
                    'vote_score'     => $d['vote_score'],
                    'answer_count'   => count($d['answers']),
                    'bookmark_count' => 0,
                    'is_answered'    => collect($d['answers'])->contains('is_accepted', true),
                    'is_featured'    => $d['is_featured'],
                    'is_pinned'      => $d['is_pinned'],
                    'is_flagged'     => $d['is_flagged'],
                    'ai_summary'     => $d['ai_summary'],
                    'ai_summary_at'  => $d['ai_summary'] ? $createdAt->copy()->addHours(2) : null,
                    'created_at'     => $createdAt,
                    'updated_at'     => $createdAt,
                ]
            );

            $tagIds = collect($d['tags'])
                ->map(fn ($slug) => $tags->get($slug)?->id)
                ->filter()
                ->values()
                ->all();
            $q->tags()->sync($tagIds);

            $acceptedId = null;
            foreach ($d['answers'] as $aIdx => $ansData) {
                $ansAuthor = $users[$ansData['user']];
                $ansCreated = $createdAt->copy()->addHours(3 + ($aIdx * 2));
                $a = Answer::updateOrCreate(
                    ['question_id' => $q->id, 'user_id' => $ansAuthor->id],
                    [
                        'answer'      => $ansData['answer'],
                        'vote_score'  => $ansData['vote_score'],
                        'is_accepted' => $ansData['is_accepted'],
                        'is_flagged'  => $ansData['is_flagged'],
                        'created_at'  => $ansCreated,
                        'updated_at'  => $ansCreated,
                    ]
                );
                if ($ansData['is_accepted']) {
                    $acceptedId = $a->id;
                }
                $seededAnswers[] = $a;
            }

            if ($acceptedId) {
                $q->update(['accepted_answer_id' => $acceptedId]);
            }

            $seededQuestions[] = $q;
        }

        // 3. Seed Bookmarks, Votes, and Follows
        $bookmarkPairs = [
            [$users['sarah_dev']->id, $seededQuestions[0]->id],
            [$users['alex_cloud']->id, $seededQuestions[0]->id],
            [$users['priya_ux']->id, $seededQuestions[2]->id],
            [$users['marcus_eng']->id, $seededQuestions[4]->id],
        ];
        foreach ($bookmarkPairs as [$uid, $qid]) {
            DB::table('bookmarks')->updateOrInsert(
                ['user_id' => $uid, 'question_id' => $qid],
                ['created_at' => now()->subDays(1), 'updated_at' => now()->subDays(1)]
            );
        }

        $votePairs = [
            [$users['sarah_dev']->id, 'question', $seededQuestions[0]->id, 1],
            [$users['alex_cloud']->id, 'question', $seededQuestions[0]->id, 1],
            [$users['parth']->id, 'question', $seededQuestions[1]->id, 1],
            [$users['priya_ux']->id, 'question', $seededQuestions[2]->id, 1],
            [$users['marcus_eng']->id, 'answer', $seededAnswers[0]->id, 1],
        ];
        foreach ($votePairs as [$uid, $type, $vid, $val]) {
            DB::table('votes')->updateOrInsert(
                ['user_id' => $uid, 'votable_type' => $type, 'votable_id' => $vid],
                ['value' => $val, 'created_at' => now()->subDays(1), 'updated_at' => now()->subDays(1)]
            );
        }

        $followPairs = [
            [$users['alex_cloud']->id, $users['sarah_dev']->id],
            [$users['priya_ux']->id, $users['parth']->id],
            [$users['elena_data']->id, $users['marcus_eng']->id],
            [$users['parth']->id, $users['sarah_dev']->id],
        ];
        foreach ($followPairs as [$followerId, $followingId]) {
            DB::table('follows')->updateOrInsert(
                ['follower_id' => $followerId, 'following_id' => $followingId],
                ['created_at' => now()->subDays(3), 'updated_at' => now()->subDays(3)]
            );
        }

        // 4. Award Badges Based on Real Activity
        $firstQBadge = Badge::where('criteria', 'first_question')->first();
        $firstABadge = Badge::where('criteria', 'first_answer')->first();
        $acceptedBadge = Badge::where('criteria', 'first_accepted_answer')->first();
        $leaderBadge = Badge::where('criteria', 'reputation_1000')->first();

        foreach ($users as $u) {
            if ($firstQBadge && $u->questions()->count() >= 1) {
                DB::table('user_badges')->updateOrInsert(
                    ['user_id' => $u->id, 'badge_id' => $firstQBadge->id],
                    ['awarded_at' => now()->subDays(5)]
                );
            }
            if ($firstABadge && $u->answers()->count() >= 1) {
                DB::table('user_badges')->updateOrInsert(
                    ['user_id' => $u->id, 'badge_id' => $firstABadge->id],
                    ['awarded_at' => now()->subDays(4)]
                );
            }
            if ($acceptedBadge && $u->answers()->where('is_accepted', true)->count() >= 1) {
                DB::table('user_badges')->updateOrInsert(
                    ['user_id' => $u->id, 'badge_id' => $acceptedBadge->id],
                    ['awarded_at' => now()->subDays(3)]
                );
            }
            if ($leaderBadge && $u->reputation >= 1000) {
                DB::table('user_badges')->updateOrInsert(
                    ['user_id' => $u->id, 'badge_id' => $leaderBadge->id],
                    ['awarded_at' => now()->subDays(2)]
                );
            }
        }

        // 5. Clean Reputation Transactions
        $repRows = [
            [$users['parth']->id, 5, 'Published a new discussion', 'question', $seededQuestions[0]->id, 6],
            [$users['sarah_dev']->id, 50, 'Answer accepted as solution', 'answer', $seededAnswers[0]->id, 5],
            [$users['parth']->id, 50, 'Answer accepted as solution', 'answer', $seededAnswers[3]->id, 4],
            [$users['marcus_eng']->id, 10, 'Posted a helpful answer', 'answer', $seededAnswers[6]->id, 2],
        ];
        foreach ($repRows as [$uid, $pts, $reason, $refType, $refId, $days]) {
            DB::table('reputation_transactions')->insert([
                'user_id'        => $uid,
                'points'         => $pts,
                'reason'         => $reason,
                'reference_type' => $refType,
                'reference_id'   => $refId,
                'created_at'     => now()->subDays($days),
                'updated_at'     => now()->subDays($days),
            ]);
        }

        // 6. Clean Reports & Moderation Actions (for Admin & Moderator Queues)
        $flaggedAnswer = collect($seededAnswers)->firstWhere('is_flagged', true);
        if ($flaggedAnswer) {
            $pendingReportId = DB::table('reports')->insertGetId([
                'reporter_id'     => $users['marcus_eng']->id,
                'reportable_type' => 'answer',
                'reportable_id'   => $flaggedAnswer->id,
                'reason'          => 'spam',
                'details'         => 'Promotional off-topic crypto spam reply on an engineering career thread.',
                'status'          => 'pending',
                'reviewed_by'     => null,
                'reviewed_at'     => null,
                'created_at'      => now()->subHours(5),
                'updated_at'      => now()->subHours(5),
            ]);
        }

        $dismissedReportId = DB::table('reports')->insertGetId([
            'reporter_id'     => $users['elena_data']->id,
            'reportable_type' => 'question',
            'reportable_id'   => $seededQuestions[2]->id,
            'reason'          => 'other',
            'details'         => 'Checked whether this belongs in Philosophy instead of Productivity.',
            'status'          => 'dismissed',
            'reviewed_by'     => $moderator?->id,
            'reviewed_at'     => now()->subDays(1),
            'created_at'      => now()->subDays(2),
            'updated_at'      => now()->subDays(1),
        ]);

        if ($moderator) {
            DB::table('moderation_actions')->insert([
                [
                    'moderator_id'   => $moderator->id,
                    'action_type'    => 'dismiss_report',
                    'target_type'    => 'report',
                    'target_id'      => $dismissedReportId,
                    'reason'         => 'Topic fits Productivity & Habits well; no guideline violation.',
                    'report_id'      => $dismissedReportId,
                    'ai_flag_source' => false,
                    'created_at'     => now()->subDays(1),
                    'updated_at'     => now()->subDays(1),
                ],
                [
                    'moderator_id'   => $moderator->id,
                    'action_type'    => 'dismiss_flag',
                    'target_type'    => 'question',
                    'target_id'      => $seededQuestions[1]->id,
                    'reason'         => 'Reviewed AI flag and confirmed technical discussion is constructive.',
                    'report_id'      => null,
                    'ai_flag_source' => true,
                    'created_at'     => now()->subHours(12),
                    'updated_at'     => now()->subHours(12),
                ],
            ]);
        }

        // 7. Clean Admin Audit Logs
        if ($adminRecord) {
            DB::table('audit_logs')->insert([
                [
                    'admin_id'    => $adminRecord->id,
                    'action'      => 'admin_login',
                    'target_type' => 'admin',
                    'target_id'   => $adminRecord->id,
                    'details'     => 'Administrator signed in to the Admin Console.',
                    'ip_address'  => '127.0.0.1',
                    'created_at'  => now()->subDays(2),
                    'updated_at'  => now()->subDays(2),
                ],
                [
                    'admin_id'    => $adminRecord->id,
                    'action'      => 'pin_question',
                    'target_type' => 'question',
                    'target_id'   => $seededQuestions[0]->id,
                    'details'     => 'Pinned featured startup scaling discussion.',
                    'ip_address'  => '127.0.0.1',
                    'created_at'  => now()->subDays(1),
                    'updated_at'  => now()->subDays(1),
                ],
                [
                    'admin_id'    => $adminRecord->id,
                    'action'      => 'update_reputation_settings',
                    'target_type' => 'settings',
                    'target_id'   => null,
                    'details'     => 'Verified platform reputation earn/lose point rules.',
                    'ip_address'  => '127.0.0.1',
                    'created_at'  => now()->subHours(6),
                    'updated_at'  => now()->subHours(6),
                ],
            ]);
        }

        // 8. Clean Contact Messages
        DB::table('contact_messages')->insert([
            [
                'name'       => 'Neha Kapoor',
                'email'      => 'neha.kapoor@example.com',
                'subject'    => 'Community Partnership Inquiry',
                'message'    => 'Hello DiscussHub team, we host a monthly engineering meetup and would love to feature community Q&A threads.',
                'is_read'    => false,
                'created_at' => now()->subHours(8),
                'updated_at' => now()->subHours(8),
            ],
            [
                'name'       => 'David Chen',
                'email'      => 'david.chen@example.com',
                'subject'    => 'Tag Suggestion: Distributed Systems',
                'message'    => 'Could we add a dedicated tag for distributed-systems under Software & Engineering?',
                'is_read'    => true,
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(2),
            ],
        ]);

        // 9. Sync Exact Denormalized Counts
        Question::all()->each(function ($q) {
            $q->update([
                'answer_count'   => $q->answers()->count(),
                'bookmark_count' => DB::table('bookmarks')->where('question_id', $q->id)->count(),
            ]);
        });

        Tag::all()->each(function ($tag) {
            $tag->update([
                'usage_count' => $tag->questions()->count(),
            ]);
        });

        User::all()->each(function ($u) {
            $u->update([
                'followers_count' => DB::table('follows')->where('following_id', $u->id)->count(),
                'following_count' => DB::table('follows')->where('follower_id', $u->id)->count(),
            ]);
        });
    }
}
