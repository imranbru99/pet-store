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
                'phone' => '(512) 555-0164',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wagledger.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0164',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'floor@wagledger.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0164',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Wagledger Pet Co',
            'company_phone' => '(512) 555-0164',
            'company_email' => 'hello@wagledger.example',
            'whatsapp' => '15125550164',
            'service_area' => 'Austin, South Congress, Round Rock & Travis County',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Adult Dog Food Bag', 'sku' => 'PET-DOG', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 64, 'stock_qty' => 90],
            ['name' => 'Cat Food Case', 'sku' => 'PET-CAT', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 48, 'stock_qty' => 70],
            ['name' => 'Enrichment Puzzle Toy', 'sku' => 'PET-TOY', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 24, 'stock_qty' => 120],
            ['name' => 'Nutrition Consult', 'sku' => 'PET-NUT', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Groom Bath & Brush', 'sku' => 'PET-GRM', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Special Diet Order Fee', 'sku' => 'PET-SO', 'category' => 'service', 'unit_cost' => 5, 'unit_price' => 12, 'stock_qty' => 999],
            ['name' => 'Flea & Tick Aisle Kit', 'sku' => 'PET-FT', 'category' => 'supplies', 'unit_cost' => 14, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Bag Hold Deposit', 'sku' => 'PET-HOLD', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 10, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Hale', 'email' => 'jordan@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1500 S Congress Ave'],
            ['name' => 'Priya Nair', 'email' => 'priya@southpawwalks.com', 'phone' => '(512) 555-3310', 'company' => 'Southpaw Walks', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '2100 W Ben White'],
            ['name' => 'Chris Ortega', 'email' => 'ops@roundrockpets.org', 'phone' => '(512) 555-3399', 'company' => 'Round Rock Pet Sit', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '300 E Main St'],
            ['name' => 'Morgan Ellis', 'email' => 'morgan.ellis@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '200 W 2nd St'],
            ['name' => 'Sam Okonkwo', 'email' => 'sam@travispetcare.com', 'phone' => '(512) 555-3177', 'company' => 'Travis Pet Care', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78757', 'address' => '7600 Burnet Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Nutrition transition — Hale', 'service_type' => 'nutrition', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 128],
            ['customer' => 1, 'title' => 'Groom route — Southpaw Walks', 'service_type' => 'groom', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 330],
            ['customer' => 2, 'title' => 'Special diet — Round Rock', 'service_type' => 'special', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 48],
            ['customer' => 3, 'title' => 'Bag holds — Ellis', 'service_type' => 'autoship', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 192, 'final_amount' => 190],
            ['customer' => 4, 'title' => 'Enrichment desk — Travis Pet Care', 'service_type' => 'enrich', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 192, 'final_amount' => 192],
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
                    'notes' => 'Seeded demo job for Wagledger ERP.',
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
            ['title' => 'Nutrition desk — Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Groom — Southpaw client dog'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'groom',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Diet Transitions Without the Stomach Drama',
                'excerpt' => 'Slow swaps beat overnight bag flips.',
                'cover' => 'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?auto=format&fit=crop&w=1200&q=80',
                'body' => "Wagledger logs transition days so sensitive pets keep eating.",
            ],
            [
                'title' => 'Enrichment That Matches Chew Strength',
                'excerpt' => 'Not every toy survives a power chewer.',
                'cover' => 'https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1200&q=80',
                'body' => "We match puzzles and chews to the dog in front of us.",
            ],
            [
                'title' => 'Groom Notes That Travel With the Pet',
                'excerpt' => 'Coat type and sensitivities belong on the appointment.',
                'cover' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pickup texts and coat notes live on one ERP visit.",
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
            ['category' => 'issues', 'title' => 'Food bag out of stock for regular', 'body' => "1. Offer bridge bag of same protein.
2. Place special order with ETA.
3. Tag the customer hold.
4. Confirm pickup."],
            ['category' => 'issues', 'title' => 'Groom no-show cascade', 'body' => "Mark the appointment, free the slot, and offer a reschedule note on the customer record."],
            ['category' => 'guides', 'title' => 'Starting a bag hold', 'body' => "1. Pick SKU.
2. Set cadence.
3. Confirm pickup window.
4. Invoice deposit if needed."],
            ['category' => 'guides', 'title' => 'From nutrition desk to first bag', 'body' => "Consult.
Select.
Transition plan.
Hold.
Pickup.
Follow-up."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create an order/visit.
3. Schedule grooms.
4. Track food SKUs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: floor and groom updates."],
            ['category' => 'troubleshoot', 'title' => 'Popular diet bag shows zero', 'body' => "Check open holds. Adjust after delivery. Reorder limited-ingredient SKUs early."],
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
