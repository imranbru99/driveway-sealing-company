<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(614) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pitchlineseal.com'],
            [
                'name' => 'Lauren Pike',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(614) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'crew@pitchlineseal.com'],
            [
                'name' => 'Nate Colburn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(614) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'PitchLine Sealcoating',
            'company_phone' => '(614) 555-0192',
            'company_email' => 'hello@pitchlineseal.com',
            'whatsapp' => '16145550192',
            'service_area' => 'Columbus, Dublin, Westerville & Central Ohio',
            'tax_rate' => '7.5',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Coal-Tar Sealer Drum (55 gal)', 'sku' => 'CTS-DRM-55', 'category' => 'sealer', 'unit_cost' => 185, 'unit_price' => 295, 'stock_qty' => 24],
            ['name' => 'Asphalt Emulsion Sealer (5 gal)', 'sku' => 'AES-PL-5', 'category' => 'sealer', 'unit_cost' => 28, 'unit_price' => 48, 'stock_qty' => 80],
            ['name' => 'Rubberized Crack Fill Box', 'sku' => 'RCF-BOX-30', 'category' => 'crackfill', 'unit_cost' => 42, 'unit_price' => 72, 'stock_qty' => 45],
            ['name' => 'Oil Spot Primer Quart', 'sku' => 'OSP-QT-1', 'category' => 'primer', 'unit_cost' => 12, 'unit_price' => 22, 'stock_qty' => 60],
            ['name' => 'Silica Sand Bag (50 lb)', 'sku' => 'SND-50', 'category' => 'sand', 'unit_cost' => 8, 'unit_price' => 14, 'stock_qty' => 120],
            ['name' => 'Cold Patch Bag (50 lb)', 'sku' => 'CPH-50', 'category' => 'patch', 'unit_cost' => 11, 'unit_price' => 19, 'stock_qty' => 90],
            ['name' => 'Squeegee Blade Pack', 'sku' => 'SQG-BLD-6', 'category' => 'tool', 'unit_cost' => 36, 'unit_price' => 64, 'stock_qty' => 18],
            ['name' => 'Striping Paint — White (5 gal)', 'sku' => 'STP-WHT-5', 'category' => 'striping', 'unit_cost' => 55, 'unit_price' => 95, 'stock_qty' => 16],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'unit', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah Briggs', 'email' => 'hannah@example.com', 'phone' => '(614) 555-3301', 'company' => null, 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43215', 'address' => '812 Briarcliff Rd'],
            ['name' => 'Omar Patel', 'email' => 'omar@dublinclinic.com', 'phone' => '(614) 555-3310', 'company' => 'Dublin Family Clinic', 'city' => 'Dublin', 'state' => 'OH', 'zip' => '43017', 'address' => '4400 Metro Pl N'],
            ['name' => 'Shelly Ortega', 'email' => 'board@oakridgehoa.org', 'phone' => '(614) 555-3399', 'company' => 'Oak Ridge HOA', 'city' => 'Westerville', 'state' => 'OH', 'zip' => '43081', 'address' => '100 Community Way'],
            ['name' => 'Derek Moss', 'email' => 'derek.moss@example.com', 'phone' => '(740) 555-3188', 'company' => null, 'city' => 'Powell', 'state' => 'OH', 'zip' => '43065', 'address' => '29 Stonebridge Ln'],
            ['name' => 'Kim Tran', 'email' => 'kim@northbayretail.com', 'phone' => '(614) 555-3177', 'company' => 'NorthBay Retail', 'city' => 'Worthington', 'state' => 'OH', 'zip' => '43085', 'address' => '760 High St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Two-coat driveway + crack fill', 'service_type' => 'residential', 'status' => 'scheduled', 'sq_ft' => 980, 'quoted_amount' => 980],
            ['customer' => 1, 'title' => 'Clinic lot phase A seal + stripe', 'service_type' => 'commercial', 'status' => 'in_progress', 'sq_ft' => 12000, 'quoted_amount' => 7800],
            ['customer' => 2, 'title' => 'HOA private street sealing', 'service_type' => 'hoa', 'status' => 'quoted', 'sq_ft' => 28000, 'quoted_amount' => 16800],
            ['customer' => 3, 'title' => 'Driveway refresh + oil prep', 'service_type' => 'residential', 'status' => 'completed', 'sq_ft' => 720, 'quoted_amount' => 720, 'final_amount' => 780],
            ['customer' => 4, 'title' => 'Retail pad patch and seal', 'service_type' => 'commercial', 'status' => 'invoiced', 'sq_ft' => 8500, 'quoted_amount' => 5950, 'final_amount' => 6100],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for PitchLine ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.075, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.075, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.075, 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Curb measure — Briggs'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'measure',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'HOA street seal day 1'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(9)->setTime(7, 0),
                'ends_at' => now()->addDays(9)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'When Ohio Freeze-Thaw Turns Hairline Cracks into Alligator',
                'excerpt' => 'Water under the pavement expands. Here is how PitchLine stops the cycle before the patch bill grows.',
                'cover' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1400&q=80',
                'body' => "Central Ohio winters punish open cracks. Water enters, freezes, and pries the asphalt apart until the surface looks like alligator hide.\n\nPitchLine cleans and fills cracks with rubberized asphalt before sealcoating. If your driveway already has networked cracks, we may recommend patch first — seal alone will not rebuild failed structure. Catch hairlines early and you keep the blacktop working another season.",
            ],
            [
                'title' => 'Coal-Tar vs Asphalt Emulsion: What Columbus Homeowners Should Know',
                'excerpt' => 'Both restore black curb appeal. The right pick depends on local rules, smell tolerance, and traffic.',
                'cover' => 'https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?auto=format&fit=crop&w=1400&q=80',
                'body' => "Coal-tar sealers are known for deep black color and fuel resistance; asphalt emulsions are widely specified where coal-tar is restricted and often smell milder during cure.\n\nPitchLine matches product to the site and local guidance, then applies two even coats with sand for texture when needed. Ask for the system on your quote — not just a per-foot number.",
            ],
            [
                'title' => 'Why We Never Seal Over Wet Oil Spots',
                'excerpt' => 'Sealer needs a clean bond. Oil is the silent peel waiting to happen under the garage apron.',
                'cover' => 'https://images.unsplash.com/photo-1416331108676-a6bd1e6e0a8e?auto=format&fit=crop&w=1400&q=80',
                'body' => "Oil blocks adhesion. PitchLine scrubbers and primers treat stained areas before the first coat. If a contractor skips this step, peeling under the apron within a season is common.\n\nMove vehicles overnight after sealing, drip-pan classics that weep fluids, and call us if a fresh coat lifts — early intervention is cheaper than a full redo.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Peeling near the garage apron', 'body' => "1. Check for oil staining under the film.\n2. Confirm the area was dry before sealing.\n3. Scrape failed film, degrease, prime, and recoat.\n4. Keep vehicles off until the new film sets."],
            ['category' => 'issues', 'title' => 'Tire tracks on fresh seal', 'body' => "Soft film plus early vehicle traffic leaves tracks. Keep cars off for ~24 hours when weather allows. Light tracks often blend after a second season; deep gouges may need a spot recoat."],
            ['category' => 'guides', 'title' => 'Residential seal day timeline', 'body' => "Day -1: Move cars, trim edges, note oil spots.\nMorning: Blow, scrub oil, fill cracks.\nMidday: First coat.\nAfternoon: Second coat when touch-dry.\n+24h: Vehicles if overnight stayed dry and warm enough."],
            ['category' => 'guides', 'title' => 'How to care for a newly sealed driveway', 'body' => "Avoid power washing for a week. Sweep grit. Place drip pans under leaking vehicles. Re-seal every 2–4 years depending on sun, salt, and traffic."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers in CRM.\n2. Create a Job/Project with sq ft and quote.\n3. Schedule appointments for measure/seal days.\n4. Convert completed jobs to invoices and record payments.\n5. Use AI Studio for blog drafts and troubleshooting suggestions.\n6. Update company Settings for phone, WhatsApp, and tax rate."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: jobs, inventory, invoices, scheduling.\nStaff: field-facing records and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Job running over sealer estimate', 'body' => "Check actual sq ft vs quote. Confirm extra coats on porous asphalt. Log additional drums on the job notes, create a change-order invoice line, and update inventory stock quantities."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache. The public chatbot and AI Studio will prefer live models when keys are present."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
