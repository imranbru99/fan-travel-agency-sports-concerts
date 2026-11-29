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
                'phone' => '(312) 555-1004',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@roarcrowdfantravel.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-1004',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@roarcrowdfantravel.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-1004',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Roarcrowd Fan Travel',
            'company_phone' => '(312) 555-1004',
            'company_email' => 'hello@roarcrowdfantravel.example',
            'whatsapp' => '13125551004',
            'service_area' => 'Chicago, Evanston, Naperville & Chicagoland fans',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Fan Travel Brief', 'sku' => 'RC-BRIEF', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Sports Away Package', 'sku' => 'RC-SPORT', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 550, 'stock_qty' => 999],
            ['name' => 'Concert City Stack', 'sku' => 'RC-CON', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Ticket-Hotel Bundle', 'sku' => 'RC-BUN', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 395, 'stock_qty' => 999],
            ['name' => 'Group Meetup Desk', 'sku' => 'RC-MEET', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Wristband Credit Pack', 'sku' => 'RC-WRIST', 'category' => 'supplies', 'unit_cost' => 70, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Travel Insurance Desk Fee', 'sku' => 'RC-INS', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'RC-SUP', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 85, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(312) 555-3301', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60606', 'address' => '233 S Wacker Dr'],
            ['name' => 'Jonah Blake', 'email' => 'jonah@evanstonfans.example', 'phone' => '(847) 555-3310', 'company' => 'Evanston Fan Club', 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '1603 Orrington Ave'],
            ['name' => 'Priya Singh', 'email' => 'ops@napervilleconcerts.example', 'phone' => '(630) 555-3399', 'company' => 'Naperville Concert Net', 'city' => 'Naperville', 'state' => 'IL', 'zip' => '60540', 'address' => '200 E 5th Ave'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(312) 555-3188', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60614', 'address' => '2000 N Lincoln Ave'],
            ['name' => 'Grace Kim', 'email' => 'grace@chicagolandfans.example', 'phone' => '(312) 555-3177', 'company' => 'Chicagoland Fan League', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60611', 'address' => '401 N Michigan Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Ortiz', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 125],
            ['customer' => 1, 'title' => 'Sports package - Evanston Fan', 'service_type' => 'sports', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 550],
            ['customer' => 2, 'title' => 'Concert stack - Naperville Concert', 'service_type' => 'concert', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 480],
            ['customer' => 3, 'title' => 'Bundle - Navarro', 'service_type' => 'bundle', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 395, 'final_amount' => 395],
            ['customer' => 4, 'title' => 'Meetup - Chicagoland Fan', 'service_type' => 'meetup', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 95],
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
                    'notes' => 'Seeded demo job for Roarcrowd ERP.',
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
            ['title' => 'Brief - Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Sports package - Evanston Fan'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'sports',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Fan Travel Briefs Need Seat Preferences on Day One',
                'excerpt' => 'A vague wishlist creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1598974357801-cbca100e65e3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Roarcrowd keeps ticket holds and hotel stacks on one Chicago board.",
            ],
            [
                'title' => 'Sports Away Packages Fail Without Gate Times',
                'excerpt' => 'A hotel booking is not a game-day plan.',
                'cover' => 'https://images.unsplash.com/photo-1606767330916-b4d22ccfba24?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sports jobs attach meetup points before kickoff.",
            ],
            [
                'title' => 'Concert Stacks Need Transfer Windows',
                'excerpt' => 'A venue pin is not a city plan.',
                'cover' => 'https://images.unsplash.com/photo-1578916171728-46686eac8d58?auto=format&fit=crop&w=1200&q=80',
                'body' => "Concert jobs publish walkable stays and transfer notes.",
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
            ['category' => 'issues', 'title' => 'Ticket allotment missing after hotel locked', 'body' => "Open the bundle job, confirm seats, and push the update."],
            ['category' => 'issues', 'title' => 'Meetup point closed after rain advisory', 'body' => "Pull the meetup desk, publish backup location, then re-share."],
            ['category' => 'guides', 'title' => 'First fan travel brief checklist', 'body' => "1. List event type and dates.
2. Note seat and lodging preferences.
3. Share group size.
4. Flag transit needs."],
            ['category' => 'guides', 'title' => 'From brief to gates open', 'body' => "Brief.
Sports or concert package.
Ticket-hotel bundle.
Meetup desk.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add fans.
2. Create packages.
3. Schedule briefs.
4. Track wristband packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Wristband inventory shows zero mid-tour', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
