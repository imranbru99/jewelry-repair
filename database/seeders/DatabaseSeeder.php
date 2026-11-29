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
                'phone' => '(206) 555-0444',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pronghaven.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0444',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'bench@pronghaven.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0444',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pronghaven Jewel Repair',
            'company_phone' => '(206) 555-0444',
            'company_email' => 'hello@pronghaven.example',
            'whatsapp' => '12065550444',
            'service_area' => 'Seattle, Bellevue, Tacoma, Kirkland & Eastside',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Prong Retip Service', 'sku' => 'JR-PRONG', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Chain Solder', 'sku' => 'JR-CHAIN', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Ring Size', 'sku' => 'JR-SIZE', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Clasp Replace', 'sku' => 'JR-CLASP', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Stone Tighten', 'sku' => 'JR-STONE', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Lobster Clasp 14k', 'sku' => 'FND-LOB', 'category' => 'inventory', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 45],
            ['name' => 'Solder Chip Assort', 'sku' => 'FND-SOL', 'category' => 'inventory', 'unit_cost' => 2.5, 'unit_price' => 0, 'stock_qty' => 100],
            ['name' => 'Rhodium Solution', 'sku' => 'FND-RHO', 'category' => 'inventory', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 20],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Kim', 'email' => 'ava.kim@example.com', 'phone' => '(206) 555-8401', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '500 Pine St'],
            ['name' => 'Noah Brooks', 'email' => 'noah@eastsidebridal.example', 'phone' => '(425) 555-8410', 'company' => 'Eastside Bridal', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '100 Bellevue Way'],
            ['name' => 'Chloe Park', 'email' => 'chloe.park@example.com', 'phone' => '(253) 555-8422', 'company' => null, 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '900 Broadway'],
            ['name' => 'Ethan Vale', 'email' => 'ethan@kirklandgal.example', 'phone' => '(425) 555-8433', 'company' => 'Kirkland Gallery', 'city' => 'Kirkland', 'state' => 'WA', 'zip' => '98033', 'address' => '150 Lake St'],
            ['name' => 'Mia Torres', 'email' => 'mia.torres@example.com', 'phone' => '(206) 555-8444', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98112', 'address' => '3400 E Madison'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Prong retip — Kim solitaire', 'service_type' => 'prong', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 125],
            ['customer' => 1, 'title' => 'Ring size — Eastside Bridal', 'service_type' => 'sizing', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 190],
            ['customer' => 2, 'title' => 'Chain solder — Park necklace', 'service_type' => 'chain', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 75],
            ['customer' => 3, 'title' => 'Clasp — Vale bracelet', 'service_type' => 'clasp', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 65, 'final_amount' => 65],
            ['customer' => 4, 'title' => 'Stone tighten — Torres ring', 'service_type' => 'stone', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 85, 'final_amount' => 85],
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
                    'notes' => 'Seeded demo job for Pronghaven ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Intake — Kim prong retip'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pickup — Vale clasp'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why We Photograph Prongs Before Torch Work',
                'excerpt' => 'Memory fails; photos do not.',
                'cover' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pronghaven documents stone seating so Seattle clients see the baseline.",
            ],
            [
                'title' => 'Ring Sizing Is a Metal Decision',
                'excerpt' => 'Karat changes heat.',
                'cover' => 'https://images.unsplash.com/photo-1573408301185-9146fe634ad0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every sizing ticket stores metal type and before/after size.",
            ],
            [
                'title' => 'Chains Fail at Weak Links First',
                'excerpt' => 'Reinforce, do not just solder.',
                'cover' => 'https://images.pexels.com/photos/1191531/pexels-photo-1191531.jpeg?auto=compress&cs=tinysrgb&w=1200',
                'body' => "We log link style so repairs match the chain weight.",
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
            ['category' => 'issues', 'title' => 'Stone loose after retip', 'body' => "1. Loupe all seats.
2. Re-seat and retighten.
3. Photo after secure.
4. Update ticket CAPA."],
            ['category' => 'issues', 'title' => 'Sized ring out of round', 'body' => "Check mandrel, truing, polish, confirm comfort fit notes."],
            ['category' => 'guides', 'title' => 'Intake checklist for jewelry', 'body' => "1. Note metal stamp.
2. List loose stones.
3. Confirm size goal.
4. Keep matching pieces."],
            ['category' => 'guides', 'title' => 'From intake to pickup', 'body' => "Photo.
Estimate.
Findings.
Bench.
Polish.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create repair tickets.
3. Schedule intake and pickup.
4. Track findings.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, scheduling.
Staff: bench notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Clasp inventory shows zero', 'body' => "Recount findings drawer. Adjust stock. Hold against open clasp jobs."],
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
