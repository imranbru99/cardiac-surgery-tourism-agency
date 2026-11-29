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
                'phone' => '(617) 555-3704',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@myoraft.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(617) 555-3704',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'cases@myoraft.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(617) 555-3704',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Myoraft Heart Pathways',
            'company_phone' => '(617) 555-3704',
            'company_email' => 'hello@myoraft.example',
            'whatsapp' => '16175553704',
            'service_area' => 'Boston, Greater Boston & U.S. cardiac surgery tourism corridors',
            'tax_rate' => '6.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Cardiology Brief', 'sku' => 'MR-BRIEF', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Clinic Match Desk', 'sku' => 'MR-CLIN', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'Procedure Stack', 'sku' => 'MR-PROC', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 380, 'stock_qty' => 999],
            ['name' => 'Records Packet Routing', 'sku' => 'MR-REC', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 155, 'stock_qty' => 999],
            ['name' => 'Recovery Lodging Desk', 'sku' => 'MR-LODGE', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 225, 'stock_qty' => 999],
            ['name' => 'Aftercare Credit Pack', 'sku' => 'MR-CARE', 'category' => 'supplies', 'unit_cost' => 36, 'unit_price' => 0, 'stock_qty' => 24],
            ['name' => 'Private Coordinator Add-On', 'sku' => 'MR-PRIV', 'category' => 'service', 'unit_cost' => 5, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Aftercare Support Day', 'sku' => 'MR-SUP', 'category' => 'service', 'unit_cost' => 6, 'unit_price' => 175, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Vargas', 'email' => 'helen@example.com', 'phone' => '(617) 555-3901', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02116', 'address' => '200 Clarendon St'],
            ['name' => 'Robert Hale', 'email' => 'robert@cambridgeheart.example', 'phone' => '(617) 555-3910', 'company' => 'Cambridge Heart Collective', 'city' => 'Cambridge', 'state' => 'MA', 'zip' => '02139', 'address' => '100 Mass Ave'],
            ['name' => 'Patricia Chen', 'email' => 'ops@brooklineserve.example', 'phone' => '(617) 555-3999', 'company' => 'Brookline Serve Collective', 'city' => 'Brookline', 'state' => 'MA', 'zip' => '02445', 'address' => '200 Beacon St'],
            ['name' => 'James Ortiz', 'email' => 'james.ortiz@example.com', 'phone' => '(617) 555-3188', 'company' => null, 'city' => 'Newton', 'state' => 'MA', 'zip' => '02458', 'address' => '222 Washington St'],
            ['name' => 'Margaret Brooks', 'email' => 'margaret@myoraftnet.example', 'phone' => '(617) 555-3177', 'company' => 'Myoraft Network', 'city' => 'Boston', 'state' => 'MA', 'zip' => '02108', 'address' => '300 Tremont St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Vargas', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 480],
            ['customer' => 1, 'title' => 'Clinic - Cambridge Heart', 'service_type' => 'clinic', 'status' => 'in_progress', 'sq_ft' => 9, 'quoted_amount' => 980],
            ['customer' => 2, 'title' => 'Procedure - Brookline Serve', 'service_type' => 'procedure', 'status' => 'quoted', 'sq_ft' => 7, 'quoted_amount' => 380],
            ['customer' => 3, 'title' => 'Records - Ortiz', 'service_type' => 'records', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 155, 'final_amount' => 155],
            ['customer' => 4, 'title' => 'Lodging - Myoraft Net', 'service_type' => 'lodging', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 225, 'final_amount' => 225],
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
                    'notes' => 'Seeded demo job for Myoraft ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2) : 0,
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
            ['title' => 'Brief - Vargas'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Clinic - Cambridge Heart'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'clinic',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Cardiology Briefs Need Clinic Windows on Day One',
                'excerpt' => 'A vague clinic list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1524492412937-b28074a5d7da?auto=format&fit=crop&w=1200&q=80',
                'body' => "Myoraft keeps aftercare holds and kit counts on one Boston board.",
            ],
            [
                'title' => 'Procedure Stacks Fail Without Aftercare Backups',
                'excerpt' => 'An OR slot alone is not a cardiac plan.',
                'cover' => 'https://images.unsplash.com/photo-1587474260584-136574528ed5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Procedure jobs attach aftercare notes before tickets lock.",
            ],
            [
                'title' => 'Records Packet Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose imaging counts.',
                'cover' => 'https://images.unsplash.com/photo-1593693411515-c20261bcad6e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Records jobs publish credits per case.",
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
            ['category' => 'issues', 'title' => 'Clinic cancelled after procedure days locked', 'body' => "Open the clinic desk, hold procedure days, then update the case with alternate clinics."],
            ['category' => 'issues', 'title' => 'Records packet short mid-case', 'body' => "Pull the records board, reissue packet notes, then confirm with the clinic desk."],
            ['category' => 'guides', 'title' => 'First cardiology brief checklist', 'body' => "1. List goals and imaging.
2. Note clinic preferences.
3. Share aftercare windows.
4. Flag lodging budget band."],
            ['category' => 'guides', 'title' => 'From brief to last aftercare morning', 'body' => "Brief.
Clinic match.
Procedure stack.
Records routing.
Recovery lodging.
Aftercare support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers.
2. Create cardiac cases.
3. Schedule cardiology briefs.
4. Track aftercare packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-case', 'body' => "Reconcile issued packs against open cases, restock, and pause add-ons until counts match."],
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
    }
}
