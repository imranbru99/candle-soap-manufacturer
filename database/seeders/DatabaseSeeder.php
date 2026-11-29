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
                'phone' => '(802) 555-0755',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@kilnlather.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(802) 555-0755',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@kilnlather.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(802) 555-0755',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kilnlather Works',
            'company_phone' => '(802) 555-0755',
            'company_email' => 'hello@kilnlather.example',
            'whatsapp' => '18025550755',
            'service_area' => 'Burlington, Chittenden County & New England wholesale accounts',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Candle Pour — 48 Jars', 'sku' => 'CS-CND48', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 720, 'stock_qty' => 999],
            ['name' => 'Soap Batch — 60 Bars', 'sku' => 'CS-SOAP60', 'category' => 'service', 'unit_cost' => 140, 'unit_price' => 540, 'stock_qty' => 999],
            ['name' => 'Scent R&D Sample Set', 'sku' => 'CS-SCENT', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Private Label Setup', 'sku' => 'CS-PL', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 350, 'stock_qty' => 999],
            ['name' => 'Wholesale Case — Mixed', 'sku' => 'CS-CASE', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 288, 'stock_qty' => 999],
            ['name' => 'Wick Bundle (500)', 'sku' => 'SUP-WICK', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Soy Wax Bag (50lb)', 'sku' => 'INV-WAX', 'category' => 'inventory', 'unit_cost' => 65, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Gift Assortment Pack', 'sku' => 'CS-GIFT', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 160, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Harper Quinn', 'email' => 'harper@example.com', 'phone' => '(802) 555-8601', 'company' => null, 'city' => 'Burlington', 'state' => 'VT', 'zip' => '05401', 'address' => '40 Church St'],
            ['name' => 'Eli Morse', 'email' => 'eli@greenmountgoods.example', 'phone' => '(802) 555-8610', 'company' => 'Green Mount Goods', 'city' => 'Montpelier', 'state' => 'VT', 'zip' => '05602', 'address' => '100 State St'],
            ['name' => 'Nora Blake', 'email' => 'ops@champlainmarkets.org', 'phone' => '(802) 555-8699', 'company' => 'Champlain Markets', 'city' => 'South Burlington', 'state' => 'VT', 'zip' => '05403', 'address' => '900 Shelburne Rd'],
            ['name' => 'Theo Grant', 'email' => 'theo.grant@example.com', 'phone' => '(518) 555-8688', 'company' => null, 'city' => 'Plattsburgh', 'state' => 'NY', 'zip' => '12901', 'address' => '20 Margaret St'],
            ['name' => 'Lila Chen', 'email' => 'lila@newenglandboutiques.example', 'phone' => '(603) 555-8677', 'company' => 'New England Boutiques', 'city' => 'Manchester', 'state' => 'NH', 'zip' => '03101', 'address' => '800 Elm St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Candle pour — Quinn retail restock', 'service_type' => 'candle', 'status' => 'scheduled', 'sq_ft' => 48, 'quoted_amount' => 720],
            ['customer' => 1, 'title' => 'Soap batch — Green Mount', 'service_type' => 'soap', 'status' => 'in_progress', 'sq_ft' => 60, 'quoted_amount' => 540],
            ['customer' => 2, 'title' => 'Private label — Champlain Markets', 'service_type' => 'private', 'status' => 'quoted', 'sq_ft' => 120, 'quoted_amount' => 350],
            ['customer' => 3, 'title' => 'Wholesale case — Grant', 'service_type' => 'wholesale', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 288, 'final_amount' => 280],
            ['customer' => 4, 'title' => 'Gift assortment — NE Boutiques', 'service_type' => 'gift', 'status' => 'invoiced', 'sq_ft' => 24, 'quoted_amount' => 160, 'final_amount' => 160],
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
                    'notes' => 'Seeded demo job for Kilnlather ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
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
            ['title' => 'Sample tasting — Harper Quinn'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'sample',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Label proof — Champlain Markets'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'proof',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Batch Lots Beat Mystery Burns',
                'excerpt' => 'Every jar needs a pour day.',
                'cover' => 'https://images.unsplash.com/photo-1603006905003-be475563bc59?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kilnlather maps lot codes to pour logs so retailers can restock the same burn profile.",
            ],
            [
                'title' => 'Scent Locks Before Scale-Up',
                'excerpt' => 'Approve the sample, freeze the formula.',
                'cover' => 'https://images.unsplash.com/photo-1608571423902-eed4a5adaeb8?auto=format&fit=crop&w=1200&q=80',
                'body' => "Wholesale reorders fail when R&D keeps tweaking mid-run — we lock after approval.",
            ],
            [
                'title' => 'Case Packs That Match Invoices',
                'excerpt' => 'Count before the truck.',
                'cover' => 'https://images.unsplash.com/photo-1556228578-0d85b1a4d571?auto=format&fit=crop&w=1200&q=80',
                'body' => "Wholesale cases reconcile units to invoices so receiving docks stay calm.",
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
            ['category' => 'issues', 'title' => 'Wholesale scent mismatch complaint', 'body' => "1. Pull lot code.
2. Compare to locked formula.
3. Offer remake or credit.
4. Pause open ads on that SKU."],
            ['category' => 'issues', 'title' => 'Soap curing slower than calendar', 'body' => "Extend cure date on the batch, notify buyer, and reschedule ship."],
            ['category' => 'guides', 'title' => 'First wholesale sample week', 'body' => "1. Pick scents.
2. Sample pour.
3. Burn/use test.
4. Lock formula.
5. Quote case MOQ."],
            ['category' => 'guides', 'title' => 'From pour to case ship', 'body' => "Pour.
Cure.
Label.
Case.
Invoice.
Ship."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add wholesale buyers.
2. Create batch jobs.
3. Schedule pour/cure windows.
4. Track wax and wick stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: batches, inventory, invoices, scheduling.
Staff: batch status and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Wax inventory shows zero mid-pour', 'body' => "Check open batches holding wax. Return unused bags. Reorder under threshold."],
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
