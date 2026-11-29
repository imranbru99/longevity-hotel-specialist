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
                'phone' => '(858) 555-4923',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@chronovale.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(858) 555-4923',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'stays@chronovale.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(858) 555-4923',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Chronovale Longevity Hotels',
            'company_phone' => '(858) 555-4923',
            'company_email' => 'hello@chronovale.example',
            'whatsapp' => '18585554923',
            'service_area' => 'San Diego, Southern California & U.S. longevity hotel specialist corridors',
            'tax_rate' => '7.75',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Brief', 'sku' => 'CV-BRIEF', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Biomarker Match Desk', 'sku' => 'CV-BIO', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'Longevity Itinerary', 'sku' => 'CV-LON', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 390, 'stock_qty' => 999],
            ['name' => 'Restorative Lodging Desk', 'sku' => 'CV-RST', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Protocol Packet Routing', 'sku' => 'CV-PROT', 'category' => 'service', 'unit_cost' => 26, 'unit_price' => 190, 'stock_qty' => 999],
            ['name' => 'Traveler Care Pack', 'sku' => 'CV-CARE', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 42],
            ['name' => 'Private Concierge Add-On', 'sku' => 'CV-PRIV', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Stay-Week Support Day', 'sku' => 'CV-SUP', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 200, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(858) 555-5221', 'company' => null, 'city' => 'San Diego', 'state' => 'CA', 'zip' => '92122', 'address' => '4350 La Jolla Village Dr'],
            ['name' => 'Evan Brooks', 'email' => 'evan@lajollacollective.example', 'phone' => '(858) 555-5222', 'company' => 'La Jolla Collective', 'city' => 'La Jolla', 'state' => 'CA', 'zip' => '92037', 'address' => '100 Prospect St'],
            ['name' => 'Maya Quinn', 'email' => 'ops@delmarserve.example', 'phone' => '(858) 555-5223', 'company' => 'Del Mar Serve Collective', 'city' => 'Del Mar', 'state' => 'CA', 'zip' => '92014', 'address' => '200 Camino Del Mar'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(858) 555-5224', 'company' => null, 'city' => 'Carlsbad', 'state' => 'CA', 'zip' => '92008', 'address' => '222 State St'],
            ['name' => 'Avery Ng', 'email' => 'avery@chronovalenet.example', 'phone' => '(858) 555-5225', 'company' => 'Chronovale Network', 'city' => 'San Diego', 'state' => 'CA', 'zip' => '92101', 'address' => '300 Broadway'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 480],
            ['customer' => 1, 'title' => 'Biomarker - La Jolla Collective', 'service_type' => 'biomarker', 'status' => 'in_progress', 'sq_ft' => 7, 'quoted_amount' => 980],
            ['customer' => 2, 'title' => 'Longevity - Del Mar Serve', 'service_type' => 'longevity', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 390],
            ['customer' => 3, 'title' => 'Restorative - Park', 'service_type' => 'restorative', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 320, 'final_amount' => 320],
            ['customer' => 4, 'title' => 'Protocol - Chronovale Net', 'service_type' => 'protocol', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 190, 'final_amount' => 190],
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
                    'notes' => 'Seeded demo job for Chronovale ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.75/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.75/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.75/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Biomarker - La Jolla Collective'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'biomarker',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Briefs Need Biomarker Windows on Day One',
                'excerpt' => 'A vague panel list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1491555103944-7c647fd857a2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Chronovale keeps suite holds and kit counts on one San Diego board.",
            ],
            [
                'title' => 'Longevity Itineraries Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not a longevity hotel plan.',
                'cover' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Longevity jobs attach protocol notes before deposits lock.",
            ],
            [
                'title' => 'Protocol Packets Need Inventory Credits',
                'excerpt' => 'Group chats lose kit counts.',
                'cover' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Protocol jobs publish credits per stay.",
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
            ['category' => 'issues', 'title' => 'Biomarker panel cancelled after stay nights locked', 'body' => "Open the biomarker desk, hold stay nights, then update the match with alternate suites."],
            ['category' => 'issues', 'title' => 'Protocol packet short mid-stay', 'body' => "Pull the protocol board, reissue packet notes, then confirm with the restorative desk."],
            ['category' => 'guides', 'title' => 'First longevity hotel intake checklist', 'body' => "1. List hotels and biomarker needs.
2. Note restorative preferences.
3. Share suite windows.
4. Flag protocol budget band."],
            ['category' => 'guides', 'title' => 'From intake to last checkout close', 'body' => "Intake.
Biomarker match.
Longevity itinerary.
Restorative lodging.
Protocol packet.
Stay-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create longevity hotel matches.
3. Schedule intakes.
4. Track care packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: stays, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-stay', 'body' => "Reconcile issued packs against open stays, restock, and pause add-ons until counts match."],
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
