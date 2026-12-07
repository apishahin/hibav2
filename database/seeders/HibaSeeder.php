<?php

namespace Database\Seeders;

use App\Models\AbuseReport;
use App\Models\AdminSetting;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\GratitudeNote;
use App\Models\ImpactMetric;
use App\Models\Listing;
use App\Models\SafeHub;
use App\Models\User;
use App\Models\Conversation;
use App\Models\Handover;
use App\Models\HibaNotification;
use App\Models\Message;
use App\Models\Ward;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds the exact dataset rendered by the original HTML screens:
 * 8 discovery cards, category pills with their counts, the impact counters,
 * the featured winter campaign and the three gratitude-wall stories.
 */
class HibaSeeder extends Seeder
{
    public function run(): void
    {
        // ---------------------------------------------------------------- wards
        $dhanmondi = Ward::updateOrCreate(['name_en' => 'Dhanmondi Ward 15'], [
            'name_bn' => 'ধানমন্ডি ১৫ নং ওয়ার্ড',
            'division' => 'Dhaka',
            'latitude' => 23.7461,
            'longitude' => 90.3742,
        ]);

        $mirpur = Ward::updateOrCreate(['name_en' => 'Mirpur Ward 10'], [
            'name_bn' => 'মিরপুর ১০ নং ওয়ার্ড',
            'division' => 'Dhaka',
            'latitude' => 23.8069,
            'longitude' => 90.3687,
        ]);

        // ------------------------------------------------------------- safe hub
        $hub = SafeHub::updateOrCreate(['name_en' => 'Rabindra Sarobar Lake Pavilion'], [
            'ward_id' => $dhanmondi->id,
            'name_bn' => 'রবীন্দ্র সরোবর লেক প্যাভিলিয়ন',
            'gate_identifier' => 'Gate 3',
            'address' => 'Lake Road 27, Dhanmondi, Dhaka 1205',
            'latitude' => 23.7435,
            'longitude' => 90.3735,
            'daylight_score' => 98,
            'has_cctv' => true,
            'has_rain_canopy' => true,
            'micro_spots' => [
                ['id' => 1, 'name' => 'Table #1 Lake Walk', 'decal' => '#01'],
                ['id' => 4, 'name' => 'Table #4 Rain Canopy', 'decal' => '#04'],
                ['id' => 6, 'name' => 'Table #6 Gate 3 Bench', 'decal' => '#06'],
            ],
        ]);

        // ---------------------------------------------------------------- users
        $donors = [
            ['name' => 'Tanvir Hasan', 'name_bn' => 'তানভীর হাসান', 'email' => 'tanvir@hiba.org', 'avatar_initial' => 'টি', 'area' => 'Mirpur 10', 'ward_id' => $mirpur->id, 'trust_label' => 'Top Giver ⭐ • 42 shared', 'gifts_given_count' => 42, 'karma_points' => 512, 'civic_tier' => 'Gold'],
            ['name' => 'Nusrat Jahan', 'name_bn' => 'নুসরাত জাহান', 'email' => 'nusrat@hiba.org', 'avatar_initial' => 'ন', 'area' => 'Dhanmondi 27', 'ward_id' => $dhanmondi->id, 'is_active_mediator' => true, 'mediator_license_id' => 'HIB-MED-2024-DH22', 'mediator_verified_at' => now()->subYear(), 'trust_label' => 'Verified Neighbor ✓ • 19 shared', 'gifts_given_count' => 19, 'karma_points' => 445, 'civic_tier' => 'Silver'],
            ['name' => 'Mahmudul Haque', 'name_bn' => 'মাহমুদুল হক', 'email' => 'mahmudul@hiba.org', 'avatar_initial' => 'ম', 'area' => 'Uttara Sector 7', 'trust_label' => 'Community Pillar 🏅 • 63 shared', 'gifts_given_count' => 63, 'karma_points' => 884, 'civic_tier' => 'Platinum'],
            ['name' => 'Dr. Shahed Ali', 'name_bn' => 'ডা. শাহেদ আলী', 'email' => 'shahed@hiba.org', 'avatar_initial' => 'ডা', 'area' => 'Mohammadpur', 'trust_label' => 'Verified Neighbor ✓ • 8 shared', 'gifts_given_count' => 8, 'karma_points' => 210, 'civic_tier' => 'Silver'],
            ['name' => 'Farzana Karim', 'name_bn' => 'ফারজানা করিম', 'email' => 'farzana@hiba.org', 'avatar_initial' => 'ফ', 'area' => 'Gulshan 1', 'trust_label' => 'Top Giver ⭐ • 27 shared', 'gifts_given_count' => 27, 'karma_points' => 398, 'civic_tier' => 'Gold'],
            ['name' => 'Arif Chowdhury', 'name_bn' => 'আরিফ চৌধুরী', 'email' => 'arif@hiba.org', 'avatar_initial' => 'আ', 'area' => 'Banani DOHS', 'trust_label' => 'Verified Neighbor ✓ • 14 shared', 'gifts_given_count' => 14, 'karma_points' => 254, 'civic_tier' => 'Silver'],
            ['name' => 'Shakil Ahmed', 'name_bn' => 'শাকিল আহমেদ', 'email' => 'shakil@hiba.org', 'avatar_initial' => 'শ', 'area' => 'Rampura', 'trust_label' => 'Community Pillar 🏅 • 51 shared', 'gifts_given_count' => 51, 'karma_points' => 712, 'civic_tier' => 'Platinum'],
            ['name' => 'Saiful Islam', 'name_bn' => 'সাইফুল ইসলাম', 'email' => 'saiful@hiba.org', 'avatar_initial' => 'স', 'area' => 'Khilgaon', 'trust_label' => 'Verified Neighbor ✓ • 33 shared', 'gifts_given_count' => 33, 'karma_points' => 466, 'civic_tier' => 'Gold'],
        ];

        $giverModels = [];
        foreach ($donors as $data) {
            $giverModels[$data['name']] = User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'role' => 'member',
                    'dignity_score' => 100,
                    'xp_points' => 85,
                    'waste_diverted_kg' => 19.50,
                    'phone' => '017'.random_int(10000000, 99999999),
                    'phone_proxy_token' => 'proxy_'.strtolower(str_replace(' ', '', $data['name'])),
                ])
            );
        }

        // Recipients / story authors from the gratitude wall
        $kamrul = User::updateOrCreate(['email' => 'kamrul@hiba.org'], [
            'name' => 'Kamrul Islam', 'password' => Hash::make('password'),
            'avatar_initial' => 'ক', 'area' => 'Dhanmondi 8A', 'ward_id' => $dhanmondi->id,
            'role' => 'member', 'email_verified_at' => now(),
        ]);
        $sabrina = User::updateOrCreate(['email' => 'sabrina@hiba.org'], [
            'name' => 'Sabrina Sultana', 'password' => Hash::make('password'),
            'avatar_initial' => 'স', 'area' => 'Mirpur 2', 'ward_id' => $mirpur->id,
            'role' => 'member', 'email_verified_at' => now(),
        ]);
        $tahmid = User::updateOrCreate(['email' => 'tahmidur@hiba.org'], [
            'name' => 'Tahmidur Rahman', 'name_bn' => 'তাহমিদুর রহমান', 'password' => Hash::make('password'),
            'avatar_initial' => 'T', 'area' => 'Shantinagar', 'role' => 'member',
            'email_verified_at' => now(),
        ]);

        // Demo member + steward accounts
        $member = User::updateOrCreate(['email' => 'member@hiba.org'], [
            'name' => 'Rehana Akter', 'name_bn' => 'রেহানা আক্তার', 'password' => Hash::make('password'),
            'avatar_initial' => 'র', 'area' => 'Dhanmondi 8A', 'ward_id' => $dhanmondi->id,
            'role' => 'member', 'email_verified_at' => now(),
            'karma_points' => 445, 'xp_points' => 85, 'civic_tier' => 'Gold',
            'gifts_given_count' => 13, 'duas_received_count' => 28,
            'waste_diverted_kg' => 19.50, 'dignity_score' => 100,
            'trust_label' => 'Top Giver ⭐ • 13 shared',
            'phone' => '01711000000', 'phone_proxy_token' => 'proxy_member',
            // Active ward mediator, as the mediator-card design assumes.
            'is_active_mediator' => true, 'mediator_license_id' => 'HIB-MED-2024-DH15',
            'mediator_verified_at' => now()->subMonths(3),
        ]);

        User::updateOrCreate(['email' => 'steward@hiba.org'], [
            'name' => 'Hiba Steward', 'name_bn' => 'হীবা স্টুয়ার্ড', 'password' => Hash::make('password'),
            'role' => 'admin', 'email_verified_at' => now(), 'avatar_initial' => 'হ',
            'area' => 'Civic Hall', 'phone' => '01711000001', 'phone_proxy_token' => 'proxy_steward',
        ]);

        // ----------------------------------------------------------- categories
        // ধাপ O: both language names from the start. `label_bn` existed on the table and on the
        // admin screen but was never filled, so the category row stayed English on a Bangla page
        // while the gifts underneath were Bangla.
        $categories = [
            ['slug' => 'all', 'label' => 'All Items', 'label_bn' => 'সব উপহার', 'glyph' => null, 'display_count' => 1240, 'position' => 0],
            ['slug' => 'winter_warmth', 'label' => 'Winter Warmth', 'label_bn' => 'শীতের উষ্ণতা', 'glyph' => '❄️', 'display_count' => 342, 'position' => 1],
            ['slug' => 'books_study', 'label' => 'Books & Study', 'label_bn' => 'বই ও পড়াশোনা', 'glyph' => '📚', 'display_count' => 218, 'position' => 2],
            ['slug' => 'kids_baby', 'label' => 'Kids & Baby', 'label_bn' => 'শিশু ও বাচ্চা', 'glyph' => '🍼', 'display_count' => 184, 'position' => 3],
            ['slug' => 'home_kitchen', 'label' => 'Home & Kitchen', 'label_bn' => 'ঘর ও রান্নাঘর', 'glyph' => '🍳', 'display_count' => 165, 'position' => 4],
            ['slug' => 'electronics', 'label' => 'Electronics', 'label_bn' => 'ইলেকট্রনিক্স', 'glyph' => '💻', 'display_count' => 98, 'position' => 5],
            ['slug' => 'medical_mobility', 'label' => 'Medical & Mobility', 'label_bn' => 'চিকিৎসা ও চলাচল', 'glyph' => '🩹', 'display_count' => 64, 'position' => 6],
            ['slug' => 'food_pantry', 'label' => 'Free Food / Pantry', 'label_bn' => 'খাদ্য ও প্যান্ট্রি', 'glyph' => '🍲', 'display_count' => 112, 'position' => 7],
        ];
        foreach ($categories as $c) {
            Category::updateOrCreate(['slug' => $c['slug']], $c);
        }

        // ------------------------------------------------------------- listings
        $cards = json_decode(file_get_contents(base_path('database/seeders/data/cards.json')), true);
        $conditionMap = ['like-new' => 'like_new', 'functional' => 'functional', 'gently-used' => 'gently_used'];

        foreach ($cards as $i => $card) {
            $giver = $giverModels[$card['giver']] ?? $member;

            // Secondary badge tone exactly as rendered in the original markup
            $tones = ['secondary', 'primary', 'outline', 'tertiary', 'outline', 'outline', 'primary', 'primary'];
            $secondaryTone = $tones[$i] ?? 'outline';
            $secondaryIcon = $secondaryTone === 'secondary' ? 'dot' : null;

            Listing::updateOrCreate(['slug' => 'hb-842-'.str_pad((string) (910 + $i), 3, '0', STR_PAD_LEFT)], [
                'user_id' => $giver->id,
                'safe_hub_id' => $hub->id,
                'title' => $card['title'],
                'description' => $card['desc_bn'],
                'category' => $card['category'],
                'condition' => $conditionMap[$card['condition']] ?? 'gently_used',
                'photo_paths' => ['/images/'.$card['img']],
                'claim_status' => 'available',
                'item_weight_kg' => $card['weight'],
                'area' => explode(' • ', $card['location'])[0],
                'area_key' => $card['area_key'],
                'distance_km' => (float) filter_var(explode(' • ', $card['location'])[1], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION),
                'handover_mode' => str_contains($card['mode'], 'Courier') ? 'courier' : 'pickup',
                'badge_primary' => $card['badges'][0] ?? '100% FREE GIFT',
                'badge_secondary' => $card['badges'][1] ?? null,
                'badge_secondary_tone' => $secondaryTone,
                'badge_secondary_icon' => $secondaryIcon,
                'is_urgent' => str_contains($card['badges'][1] ?? '', 'Urgent'),
                'duas_count' => 14,
                'sort_weight' => $i,
                'published_at' => now()->subMinutes((int) filter_var($card['time'], FILTER_SANITIZE_NUMBER_INT)),
            ]);
        }

        // ------------------------------------------------------ impact counters
        $metrics = [
            ['key' => 'gifts_shared', 'label' => 'Free Gifts Shared', 'value' => '18,420+', 'caption_bn' => '১৮,৪২০+ সফল উপহার স্থানান্তর', 'icon' => 'inventory_2', 'tone' => 'primary', 'position' => 0],
            ['key' => 'verified_givers', 'label' => 'Verified Givers', 'value' => '9,850+', 'caption_bn' => 'প্রতিবেশী ও দাতা সক্রিয় সদস্য', 'icon' => 'group', 'tone' => 'secondary', 'position' => 1],
            ['key' => 'dignity_rate', 'label' => 'Dignity Success Rate', 'value' => '99.4%', 'caption_bn' => 'নিরাপদ হ্যান্ডওভার রেটিং', 'icon' => 'verified', 'tone' => 'primary', 'position' => 2],
            ['key' => 'transaction_cost', 'label' => 'Transaction Cost', 'value' => '৳ 0', 'caption_bn' => 'কোনো ফি নেই, সর্বদা সম্পূর্ণ বিনামূল্যে', 'icon' => 'savings', 'tone' => 'primary', 'position' => 3],
        ];
        foreach ($metrics as $m) {
            ImpactMetric::updateOrCreate(['key' => $m['key']], $m);
        }

        // ------------------------------------------------------------ campaigns
        Campaign::updateOrCreate(['slug' => 'winter-warmth-drive'], [
            'eyebrow' => 'Urgent Winter Aid',
            'eyebrow_bn' => 'শীতবস্ত্র উপহার অভিযান ২০২৫',
            'title' => 'Winter Warmth Drive: Keep 3,000+ vulnerable neighbors warm',
            'summary' => 'Share excess clean blankets, sweaters, baby jackets, or room heaters. Direct neighbor handovers in Kurigram, Rangpur, and North Dhaka slums.',
            'cta_label' => 'Donate Warm Clothes',
            'icon' => 'ac_unit',
            'tone' => 'winter',
            'goal_count' => 3000,
            'raised_count' => 1834,
            'is_featured' => true,
            'is_active' => true,
        ]);

        // ------------------------------------------------------ gratitude wall
        $stories = [
            [
                'author' => $kamrul,
                'recipient' => $giverModels['Nusrat Jahan'],
                'text' => 'আমি একটি নন-প্রফিট ফ্রি পাঠশালার জন্য টেবিল ও ব্ল্যাকবোর্ড খুঁজছিলাম। ধানমন্ডির একজন শিক্ষক ভাই নিজ দায়িত্বে পাঠশালায় পৌঁছে দিলেন। হীবা প্ল্যাটফর্মে কোনো কৃত্রিমতা নেই।',
                'credit' => 'Received Classroom Supplies from Zulfiqar A.',
                'initial' => 'ক',
                'tone' => 'primary',
            ],
            [
                'author' => $sabrina,
                'recipient' => $giverModels['Dr. Shahed Ali'],
                'text' => 'শীতকালে আমার বৃদ্ধ মায়ের জন্য নেবুলাইজার প্রয়োজন ছিল যা কেনার সামর্থ্য তখন ছিল না। মিরপুরের এক আপু মাত্র ৩০ মিনিটে সাড়া দিয়ে হ্যান্ডওভার সম্পন্ন করেন। অজস্র দোয়া রইল।',
                'credit' => 'Received Medical Nebulizer from Dr. Nazneen',
                'initial' => 'স',
                'tone' => 'secondary',
            ],
            [
                'author' => $tahmid,
                'recipient' => $giverModels['Tanvir Hasan'],
                'text' => "Giving feels so natural and respected here. You never feel like you are offering 'charity'. We are just neighbours making sure good things never go to waste in Dhaka landfill.",
                'credit' => 'Shared 34 Study Books & Baby Gear',
                'initial' => 'T',
                'tone' => 'solid',
            ],
        ];

        // Registered address for the Civic Kit courier card
        \App\Models\DeliveryAddress::updateOrCreate(
            ['user_id' => $member->id, 'label' => 'Home'],
            [
                'line1' => 'House 42, Road 12/A',
                'area' => 'Dhanmondi R/A',
                'city' => 'Dhaka',
                'postcode' => '1209',
                'is_default' => true,
            ]
        );

        // ------------------------------------- demo member's own gift history
        // The persona card shows aggregate counters (13 shared, 28 duas). Those
        // numbers stay as they are; these rows give the member real records so
        // the profile tabs are not empty on a fresh `db:seed`.
        $memberGifts = [
            ['Winter Down Jacket (XL)', 'winter_warmth', 'Dhanmondi 8A', 'hb-842-901', 2, 'ad5692a549b0.jpg'],
            ['NCTB Class 9-10 Textbook Set', 'books_study', 'Dhanmondi 9A', 'hb-842-902', 2, 'f9374d7adf60.jpg'],
            ['Wooden Baby Crib', 'kids_baby', 'Dhanmondi 8A', 'hb-842-903', 2, '1e22519f30de.jpg'],
        ];

        foreach ($memberGifts as [$title, $category, $area, $slug, $weight, $photo]) {
            Listing::updateOrCreate(['slug' => $slug], [
                'user_id' => $member->id,
                'safe_hub_id' => $hub->id,
                'title' => $title,
                'description' => 'Gently used, cleaned and ready to hand over to a neighbour.',
                'category' => $category,
                'condition' => 'gently_used',
                'photo_paths' => ['/images/'.$photo],
                'claim_status' => 'available',
                'item_weight_kg' => $weight,
                'area' => $area,
                'area_key' => 'dhanmondi',
                'distance_km' => 0.8,
                'handover_mode' => 'pickup',
                'badge_primary' => '100% FREE GIFT',
                'duas_count' => 0,
            ]);
        }

        $memberDuas = [
            ['Arif Chowdhury', 'The jacket reached my father before the cold wave. You kept a promise we never even spoke about. Thank you, apa.', 'Warm Winter Jacket'],
            ['Saiful Islam', 'My son studied his whole term with the textbooks you shared. May your home always be full of light.', 'Study Books Set'],
        ];

        foreach ($memberDuas as [$authorKey, $text, $credit]) {
            GratitudeNote::updateOrCreate(
                ['author_id' => $giverModels[$authorKey]->id, 'note_text' => $text],
                [
                    'recipient_id' => $member->id,
                    'kindness_token' => 'beli_garland',
                    'kindness_label' => 'Beli Garland',
                    'is_public' => true,
                    'author_initial' => $giverModels[$authorKey]->avatar_initial,
                    'avatar_tone' => 'solid',
                    'credit_line' => $credit,
                    'stars' => 5,
                ]
            );
        }

        foreach ($stories as $story) {
            GratitudeNote::updateOrCreate(
                ['author_id' => $story['author']->id, 'note_text' => $story['text']],
                [
                    'recipient_id' => $story['recipient']->id,
                    'kindness_token' => 'beli_garland',
                    'kindness_label' => 'Beli Garland',
                    'is_public' => true,
                    'author_initial' => $story['initial'],
                    'avatar_tone' => $story['tone'],
                    'credit_line' => $story['credit'],
                    'stars' => 4,
                ]
            );
        }

        // ------------------------------------------------- conversations & chat
        $fahim = User::updateOrCreate(['email' => 'fahim@hiba.org'], [
            'name' => 'Fahim Ahmed', 'password' => Hash::make('password'),
            'avatar_initial' => 'FA', 'area' => 'Dhanmondi', 'role' => 'member',
            'email_verified_at' => now(), 'trust_label' => 'HSC Aspirant • Dhanmondi',
            'phone' => '01711000011', 'phone_proxy_token' => 'proxy_fahim',
        ]);
        $tariqul = User::updateOrCreate(['email' => 'tariqul@hiba.org'], [
            'name' => 'Tariqul Islam', 'password' => Hash::make('password'),
            'avatar_initial' => 'TI', 'area' => 'Mirpur 10', 'role' => 'member',
            'email_verified_at' => now(), 'trust_label' => 'Mirpur 10 • Caregiver',
            'phone' => '01711000012', 'phone_proxy_token' => 'proxy_tariqul',
        ]);

        $books = Listing::where('title', 'like', 'Grade 9-10 NCTB%')->first();
        $jacket = Listing::where('title', 'like', '%Winter Quilt%')->first();
        $crib = Listing::where('title', 'like', '%Crib%')->first() ?? $books;

        $member = User::where('email', 'member@hiba.org')->first();

        // The public civic desk for Dhanmondi 27 runs its exchanges through Tanvir,
        // so a donor is never also the mediator of her own gift.
        $tanvir = User::where('email', 'tanvir@hiba.org')->first();

        $conv1 = Conversation::updateOrCreate(
            ['listing_id' => $books->id, 'giver_id' => $member->id, 'recipient_id' => $fahim->id],
            [
                'status' => 'handover_live',
                'status_label' => 'Handover Live • 5:30 PM',
                'snippet' => 'I will be near Bengal Shilpalay gate...',
                'meetup_label' => 'Rabindra Sarobar Main Gate',
                'meetup_detail' => 'Open, well-lit public spot • 0.6 km away',
                'meetup_at' => now()->setTime(17, 30),
                'last_message_at' => now()->setTime(14, 25),
                'mediator_id' => $tanvir?->id,
                'unread_giver' => 2,
            ]
        );

        $conv2 = Conversation::updateOrCreate(
            ['listing_id' => $jacket->id, 'giver_id' => $member->id, 'recipient_id' => $tariqul->id],
            [
                'status' => 'request_pending',
                'status_label' => 'Request Pending',
                'snippet' => 'Salam Aapa, seeking warm jacket for...',
                'last_message_at' => now()->subDay(),
                'unread_giver' => 1,
            ]
        );

        $thread = [
            [$conv1, $fahim, 'Salam Aapa! Thank you so much for selecting my request. I will be near Dhanmondi 27 around 4:30 PM right after my coaching class at UCC.', 15],
            [$conv1, $member, 'Wa Alaikum Assalam Fahim, that works wonderfully. I have packed all 8 books and notes in a beige tote bag. I will stand near the Rabindra Sarobar Main Gate at 5:30 PM.', 22],
            [$conv1, $fahim, 'Alhamdulillah, see you at 5:30 PM Aapa! I have the 6-digit handover screen ready.', 25],
            ...($tanvir ? [[$conv1, $tanvir, 'Welcome to both sides! I will be at the Rabindra Sarobar civic desk from 5:15 PM. The "Hiba Safe Hub" sign is on the main-gate table — come straight there. I stay beside you from the greeting until the handover is verified, so nothing feels awkward.', 32]] : []),
            [$conv2, $tariqul, 'Salam Aapa, seeking warm jacket for my elderly father in Mirpur. Is it still available?', 60],
        ];

        foreach ($thread as [$conv, $sender, $body, $minutesAgo]) {
            Message::updateOrCreate(
                ['conversation_id' => $conv->id, 'sender_id' => $sender->id, 'body' => $body],
                ['created_at' => now()->setTime(14, $minutesAgo)]
            );
        }

        // ------------------------------------------------------- notifications
        $notifications = [
            ['handover', 'Grade 9-10 NCTB Textbooks Set', 'Fahim confirmed the handover at Rabindra Sarobar Main Gate for 5:30 PM.', 'handover', $books, 'Open chat', '/messages/'.$conv1->id, false, 20],
            ['handover', 'Handover PIN verified', 'Your gift was collected. The 6-digit pass matched today at 4:52 PM.', 'verified_user', $books, 'View listing', '/listings/'.$books->id, false, 90],
            ['request', 'New request from Tariqul Islam', 'Seeking the winter jacket for his elderly father in Mirpur 10.', 'handshake', $jacket, 'Review request', '/messages/'.$conv2->id, false, 180],
            ['dua', 'You received 3 duas', 'Neighbors sent blessings for the textbooks you shared.', 'favorite', $books, 'Gratitude wall', '/stories', false, 300],
            ['local_need', 'Urgent: winter blankets in Mirpur', '12 neighbors near you need blankets before Friday.', 'emergency_home', $crib, 'See campaign', '/campaigns', true, 1500],
        ];

        foreach ($notifications as [$type, $title, $body, $icon, $listing, $actionLabel, $actionUrl, $read, $minutesAgo]) {
            HibaNotification::updateOrCreate(
                ['user_id' => $member->id, 'title' => $title],
                [
                    'type' => $type, 'body' => $body, 'icon' => $icon,
                    'listing_id' => $listing?->id, 'action_label' => $actionLabel,
                    'action_url' => $actionUrl, 'is_read' => $read,
                    'created_at' => now()->subMinutes($minutesAgo),
                ]
            );
        }

        // -------------------------------------------- eligible handovers (PIN)
        $donorForHandover = User::where('email', 'nusrat@hiba.org')->first();
        $handoverListing = Listing::where('title', 'like', '%Crib%')->first() ?? $books;

        $liveHandover = Handover::updateOrCreate(
            ['listing_id' => $handoverListing->id, 'donor_id' => $donorForHandover->id],
            [
                'recipient_id' => $member->id,
                'mediator_id' => $tanvir->id ?? $donorForHandover->id,
                'safe_hub_id' => $hub->id,
                'micro_spot_decal' => '#4',
                'scheduled_at' => now()->addMinutes(18),
                'verification_pin' => '724910',
                'qr_auth_token' => hash('sha256', 'hiba-handover-'.$handoverListing->id),
                'status' => 'scheduled',
            ]
        );

        // ------------------------- claim accepted: live coordination thread
        // The screen at /handovers/{id}/exchange needs a thread between the donor,
        // the claimant and the on-duty mediator, with the agreed hub as the meetup.
        $exchangeConv = Conversation::updateOrCreate(
            [
                'listing_id' => $liveHandover->listing_id,
                'giver_id' => $liveHandover->donor_id,
                'recipient_id' => $liveHandover->recipient_id,
            ],
            [
                'mediator_id' => $liveHandover->mediator_id,
                'status' => 'handover_live',
                'status_label' => 'Match complete & wish accepted',
                'snippet' => 'Welcome to both sides! I will be at the civic desk from 5:15 PM.',
                'meetup_label' => $hub->name_en,
                'meetup_detail' => $hub->address,
                'meetup_at' => $liveHandover->scheduled_at,
                'last_message_at' => now()->subMinutes(80),
            ]
        );

        Message::where('conversation_id', $exchangeConv->id)->delete();

        $exchangeThread = [
            [$liveHandover->donor_id, 'Salam! The set is complete and clean. I will be at the hub a little before the slot so nothing is rushed. Is the agreed table easy for you to reach?', 96],
            [$liveHandover->recipient_id, 'Wa Alaikum Assalam Aapa, that works wonderfully. I will be at the gate at the agreed time and I have the 6-digit handover screen ready.', 88],
        ];

        if ($liveHandover->mediator_id) {
            $exchangeThread[] = [
                $liveHandover->mediator_id,
                'Welcome to both sides! I will be at the civic desk from 5:15 PM. The Hiba Safe Hub sign is on the table - come straight there. I stay beside you from the greeting until the handover is verified.',
                80,
            ];
        }

        foreach ($exchangeThread as [$senderId, $body, $minutesAgo]) {
            $message = Message::create([
                'conversation_id' => $exchangeConv->id,
                'sender_id' => $senderId,
                'body' => $body,
            ]);
            $message->forceFill([
                'created_at' => now()->subMinutes($minutesAgo),
                'updated_at' => now()->subMinutes($minutesAgo),
            ])->save();
        }

        // ------------------------------------------------ abuse reports (admin queue)
        $queueListings = Listing::orderBy('id')->take(6)->get();
        $reportRows = [
            ['RPT-4412', 'fake_listing', 'high', 'open', 'Photos look copied from a marketplace; same item posted three times under different names.'],
            ['RPT-4408', 'no_show', 'medium', 'open', 'Donor did not arrive at the Dhanmondi hub; recipient waited 40 minutes.'],
            ['RPT-4401', 'harassment', 'high', 'reviewing', 'Chat transcript shows repeated requests for the recipient phone number.'],
            ['RPT-4396', 'unsafe_item', 'low', 'open', 'Used baby bottle listed without a note about the cracked teat.'],
            ['RPT-4388', 'spam', 'medium', 'resolved', 'Duplicate of listing #3 — merged and removed from the feed.'],
            ['RPT-4374', 'fake_listing', 'low', 'dismissed', 'Reporter mistook a legitimately re-listed item for a duplicate.'],
        ];

        foreach ($reportRows as $i => [$ref, $reason, $severity, $status, $detail]) {
            AbuseReport::updateOrCreate(
                ['reference' => $ref],
                [
                    'reporter_id' => $member->id,
                    'reported_user_id' => $donorForHandover->id,
                    'listing_id' => $queueListings[$i % max(1, $queueListings->count())]->id ?? null,
                    'reason' => $reason,
                    'severity' => $severity,
                    'status' => $status,
                    'detail' => $detail,
                    'resolution_note' => $status === 'dismissed' ? 'No breach of conduct policy found.' : null,
                    'handled_by' => in_array($status, ['resolved', 'dismissed'], true) ? 'Tariq Rahman' : null,
                    'resolved_at' => in_array($status, ['resolved', 'dismissed'], true) ? now()->subDays($i) : null,
                    'created_at' => now()->subDays($i + 1),
                    'updated_at' => now()->subDays($i),
                ]
            );
        }

        // --------------------------------------------------- platform defaults set
        foreach ([
            'sms.provider' => 'sslwireless',
            'sms.sender_id' => 'HIBA-HUB',
            'sms.otp_length' => 6,
            'sms.otp_ttl' => 5,
            'sms.enabled' => true,
            'courier.provider' => 'steadfast',
            'courier.pickup_hub' => 'Dhanmondi Safe Hub',
            'courier.auto_dispatch' => false,
            'locale.default' => 'en',
            'locale.secondary' => 'bn',
            'locale.show_bilingual_hints' => true,
            'general.platform_name' => 'Hiba',
            'general.support_email' => 'hello@hiba.org',
            'general.hub_name' => 'Dhaka City',
            'general.handover_ttl' => 48,
            'general.show_phone' => false,
            'general.maintenance' => false,
        ] as $k => $v) {
            AdminSetting::firstOrCreate(['key' => $k], ['value' => $v, 'updated_by' => 'seeder']);
        }

    }
}
