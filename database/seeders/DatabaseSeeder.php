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
                'phone' => '(512) 555-0611',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@inkledger.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0611',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'writers@inkledger.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0611',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Inkledger Copy',
            'company_phone' => '(512) 555-0611',
            'company_email' => 'hello@inkledger.example',
            'whatsapp' => '15125550611',
            'service_area' => 'Austin, Round Rock, Cedar Park & Travis County',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Homepage Copy Pack', 'sku' => 'CP-HOME-1', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 950, 'stock_qty' => 999],
            ['name' => 'Service Page Set (3)', 'sku' => 'CP-SVC-3', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Product Blurb Batch (20)', 'sku' => 'CP-PROD-20', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Email Sequence (5)', 'sku' => 'CP-EMAIL-5', 'category' => 'service', 'unit_cost' => 160, 'unit_price' => 890, 'stock_qty' => 999],
            ['name' => 'Brand Voice Guide', 'sku' => 'CP-VOICE-1', 'category' => 'service', 'unit_cost' => 240, 'unit_price' => 1400, 'stock_qty' => 999],
            ['name' => 'Landing Page Draft', 'sku' => 'CP-LAND-1', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 780, 'stock_qty' => 999],
            ['name' => 'Retainer Hour Block (10)', 'sku' => 'CP-RET-10', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Style Reference Binder', 'sku' => 'EQ-BIND-1', 'category' => 'equipment', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 6],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Riley Morgan', 'email' => 'riley@example.com', 'phone' => '(512) 555-4401', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '200 Congress Ave'],
            ['name' => 'Casey Quinn', 'email' => 'casey@lumenlabs.example', 'phone' => '(512) 555-4410', 'company' => 'Lumen Labs', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '1100 E 5th St'],
            ['name' => 'Harper Diaz', 'email' => 'harper@roundrock.example', 'phone' => '(512) 555-4499', 'company' => null, 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '300 E Main'],
            ['name' => 'Jordan Blake', 'email' => 'jordan@cedarparkco.example', 'phone' => '(512) 555-4188', 'company' => 'Cedar Park Co', 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '450 Discovery Blvd'],
            ['name' => 'Sam Ortega', 'email' => 'sam@example.com', 'phone' => '(512) 555-4177', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1400 S Lamar'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Homepage + about rewrite', 'service_type' => 'web', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 1900],
            ['customer' => 1, 'title' => 'Product blurbs — spring SKUs', 'service_type' => 'product', 'status' => 'in_progress', 'sq_ft' => 20, 'quoted_amount' => 480],
            ['customer' => 2, 'title' => 'Welcome email sequence', 'service_type' => 'email', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 890],
            ['customer' => 3, 'title' => 'Voice guide — Cedar Park Co', 'service_type' => 'voice', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 1400, 'final_amount' => 1400],
            ['customer' => 4, 'title' => 'Landing page — Ortega launch', 'service_type' => 'landing', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 780, 'final_amount' => 780],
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
                    'notes' => 'Seeded demo job for Inkledger ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Brief call — Riley Morgan'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'web',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Revision review — Lumen Labs'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'product',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How to Write a Brief Writers Actually Use',
                'excerpt' => 'Audience, offer, proof — then draft.',
                'cover' => 'https://images.unsplash.com/photo-1471107340929-a87cd0f5b5f3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Inkledger rejects vague 'make it punchy' briefs. We lock who it is for, what they get, and why they should trust you before drafting.",
            ],
            [
                'title' => 'Revision Rounds Without Scope Creep',
                'excerpt' => 'Count the rounds on the job ticket.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'body' => "We ticket each revision so clients see remaining rounds and writers stay inside the quote.",
            ],
            [
                'title' => 'When Product Copy Needs Spec Truth',
                'excerpt' => 'Features first, adjectives second.',
                'cover' => 'https://images.unsplash.com/photo-1501504905252-473c47e087f8?auto=format&fit=crop&w=1200&q=80',
                'body' => "Blurbs that invent materials get returns. We pull from SKU notes, not wishful marketing.",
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
            ['category' => 'issues', 'title' => 'Draft missed the offer', 'body' => "Reopen the brief. Confirm primary CTA and proof before rewriting headlines."],
            ['category' => 'issues', 'title' => 'Too many stakeholders on one page', 'body' => "Assign one approver. Extra comments go into the next revision round."],
            ['category' => 'guides', 'title' => 'First website copy checklist', 'body' => "Share sitemap, audience, offer, competitors, and brand do/don'ts."],
            ['category' => 'guides', 'title' => 'From brief to publish', 'body' => "Day 0: Brief lock.
Draft.
Internal edit.
Client review.
Final polish."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a copy job.
3. Schedule brief calls.
4. Track deliverables.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: drafting and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Job stuck in review', 'body' => "Check remaining revision rounds and assigned approver on the project."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
