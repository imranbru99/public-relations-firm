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
                'phone' => '(718) 555-0141',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@signalcraftpr.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(718) 555-0141',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@signalcraftpr.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(718) 555-0141',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Signalcraft PR',
            'company_phone' => '(718) 555-0141',
            'company_email' => 'hello@signalcraftpr.example',
            'whatsapp' => '17185550141',
            'service_area' => 'Brooklyn, Manhattan, Jersey City & remote brand teams',
            'tax_rate' => '8.875',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Media Desk Retainer (mo)', 'sku' => 'PR-DESK', 'category' => 'service', 'unit_cost' => 4500, 'unit_price' => 9000, 'stock_qty' => 20],
            ['name' => 'Launch Sprint Package', 'sku' => 'PR-LAUNCH', 'category' => 'service', 'unit_cost' => 8000, 'unit_price' => 16000, 'stock_qty' => 15],
            ['name' => 'Crisis Retainer Seat', 'sku' => 'PR-CRISIS', 'category' => 'service', 'unit_cost' => 3000, 'unit_price' => 6500, 'stock_qty' => 18],
            ['name' => 'Narrative Workshop Day', 'sku' => 'PR-NARR', 'category' => 'service', 'unit_cost' => 2200, 'unit_price' => 4200, 'stock_qty' => 25],
            ['name' => 'Press Kit Print Pack', 'sku' => 'PR-KIT', 'category' => 'supplies', 'unit_cost' => 60, 'unit_price' => 140, 'stock_qty' => 80],
            ['name' => 'Media List Research Block', 'sku' => 'PR-LIST', 'category' => 'service', 'unit_cost' => 800, 'unit_price' => 1600, 'stock_qty' => 40],
            ['name' => 'Spokesperson Coaching Seat', 'sku' => 'PR-COACH', 'category' => 'service', 'unit_cost' => 500, 'unit_price' => 1100, 'stock_qty' => 35],
            ['name' => 'Influencer Brief Pack', 'sku' => 'PR-INFL', 'category' => 'supplies', 'unit_cost' => 90, 'unit_price' => 220, 'stock_qty' => 50],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Mendes', 'email' => 'ava@dumboapps.example', 'phone' => '(718) 555-3301', 'company' => 'Dumbo Apps Co', 'city' => 'Brooklyn', 'state' => 'NY', 'zip' => '11201', 'address' => '55 Washington St'],
            ['name' => 'Theo Park', 'email' => 'theo@sohocoffee.example', 'phone' => '(212) 555-3310', 'company' => 'SoHo Coffee Brands', 'city' => 'New York', 'state' => 'NY', 'zip' => '10012', 'address' => '100 Prince St'],
            ['name' => 'Riley Chen', 'email' => 'riley@jcclimate.example', 'phone' => '(201) 555-3399', 'company' => 'JC Climate Lab', 'city' => 'Jersey City', 'state' => 'NJ', 'zip' => '07302', 'address' => '30 Hudson St'],
            ['name' => 'Sam Ori', 'email' => 'sam.ori@example.com', 'phone' => '(917) 555-3388', 'company' => null, 'city' => 'Brooklyn', 'state' => 'NY', 'zip' => '11215', 'address' => '400 5th Ave'],
            ['name' => 'Nina Cross', 'email' => 'nina@manhattanfin.example', 'phone' => '(212) 555-3377', 'company' => 'Manhattan Fin Media', 'city' => 'New York', 'state' => 'NY', 'zip' => '10004', 'address' => '1 Battery Park Plz'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'App launch desk — Dumbo Apps', 'service_type' => 'launch', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 16000],
            ['customer' => 1, 'title' => 'Media retainer — SoHo Coffee', 'service_type' => 'media', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 9000],
            ['customer' => 2, 'title' => 'Crisis retainer — JC Climate', 'service_type' => 'crisis', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 6500],
            ['customer' => 3, 'title' => 'Thought leadership — Ori', 'service_type' => 'thought', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 7200, 'final_amount' => 7000],
            ['customer' => 4, 'title' => 'Narrative workshop — Manhattan Fin', 'service_type' => 'narrative', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 4200, 'final_amount' => 4200],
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
                    'notes' => 'Seeded demo job for Signalcraft ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.875/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.875/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.875/100), 2) : 0,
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
            ['title' => 'Launch kickoff — Dumbo Apps'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Spokesperson coach — SoHo Coffee'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'coaching',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Launches Need Embargo Discipline',
                'excerpt' => 'A messy day-of kills coverage.',
                'cover' => 'https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=1200&q=80',
                'body' => "Signalcraft runbooks lock assets, spokespeople, and embargo lists before outreach.",
            ],
            [
                'title' => 'Pitch Logs Beat Vanity Clip Reels',
                'excerpt' => 'Show the work weekly.',
                'cover' => 'https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clients see what was pitched, who replied, and what landed — on the campaign card.",
            ],
            [
                'title' => 'Crisis Retainers Without Panic Theater',
                'excerpt' => 'Holding statements first.',
                'cover' => 'https://images.unsplash.com/photo-1492724441997-5dc865305da7?auto=format&fit=crop&w=1200&q=80',
                'body' => "We draft, align legal, and log every version so leadership moves with receipts.",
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
            ['category' => 'issues', 'title' => 'Reporter ghosting after embargo break', 'body' => "1. Pause related pitches.
2. Document the leak.
3. Refresh the narrative brief.
4. Re-open with a corrected desk list."],
            ['category' => 'issues', 'title' => 'Crisis statement disputed mid-draft', 'body' => "Hold publish, gather facts, version the statement, get legal sign-off, then release."],
            ['category' => 'guides', 'title' => 'Prep for a launch campaign', 'body' => "1. Lock the narrative.
2. Confirm assets.
3. Name spokespeople.
4. Set embargo rules."],
            ['category' => 'guides', 'title' => 'From consult to coverage desk', 'body' => "Consult.
Brief.
List.
Pitch.
Track.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a campaign.
3. Schedule coaching.
4. Track press kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: campaigns, inventory, invoices, scheduling.
Staff: pitch notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Press kit inventory shows zero', 'body' => "Return kits on completed launches. Adjust after count. Check open campaigns holding stock."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
