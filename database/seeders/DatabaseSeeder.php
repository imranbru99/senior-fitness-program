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
                'phone' => '(503) 555-0191',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@steadystride.example'],
            [
                'name' => 'Helen Park',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'care@steadystride.example'],
            [
                'name' => 'Robert Singh',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0191',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Steadystride Fitness',
            'company_phone' => '(503) 555-0191',
            'company_email' => 'hello@steadystride.example',
            'whatsapp' => '15035550191',
            'service_area' => 'Portland, Beaverton, Lake Oswego & Pearl District',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Monthly Membership', 'sku' => 'SF-UNLIM', 'category' => 'membership', 'unit_cost' => 40, 'unit_price' => 129, 'stock_qty' => 999],
            ['name' => '8-Class Pack', 'sku' => 'SF-PACK8', 'category' => 'membership', 'unit_cost' => 35, 'unit_price' => 112, 'stock_qty' => 999],
            ['name' => 'Home Visit Assessment', 'sku' => 'SF-HOME', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Caregiver Partner Session', 'sku' => 'SF-CARE', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Balance Lab Series', 'sku' => 'SF-BAL', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Resistance Band Kit', 'sku' => 'GEAR-BAND', 'category' => 'retail', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 70],
            ['name' => 'Ankle Weight Pair', 'sku' => 'GEAR-ANK', 'category' => 'retail', 'unit_cost' => 10, 'unit_price' => 28, 'stock_qty' => 40],
            ['name' => 'Drop-In Class', 'sku' => 'SF-DROP', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 20, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Margaret Ellison', 'email' => 'margaret.ellison@example.com', 'phone' => '(503) 555-7701', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '111 SW 5th Ave'],
            ['name' => 'Harold Kim', 'email' => 'harold@beavertonseniors.example', 'phone' => '(503) 555-7710', 'company' => 'Beaverton Seniors Circle', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4755 SW Griffith Dr'],
            ['name' => 'Ruth Alvarez', 'email' => 'ops@lakeoswegocare.example', 'phone' => '(503) 555-7799', 'company' => 'Lake Oswego Care Partners', 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 A Ave'],
            ['name' => 'James Okafor', 'email' => 'james.okafor@example.com', 'phone' => '(503) 555-7188', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97201', 'address' => '1400 SW 5th Ave'],
            ['name' => 'Patricia Nguyen', 'email' => 'patricia@pearldistrictwell.example', 'phone' => '(503) 555-7177', 'company' => 'Pearl District Wellness', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '1120 NW Couch St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Membership — Margaret Ellison', 'service_type' => 'membership', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 129],
            ['customer' => 1, 'title' => 'Home assessment — Beaverton', 'service_type' => 'home', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 145],
            ['customer' => 2, 'title' => 'Balance series — Lake Oswego', 'service_type' => 'balance', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 160],
            ['customer' => 3, 'title' => 'Caregiver session — James Okafor', 'service_type' => 'caregiver', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 75, 'final_amount' => 75],
            ['customer' => 4, 'title' => 'Class pack — Pearl Wellness', 'service_type' => 'pack', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 112, 'final_amount' => 112],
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
                    'notes' => 'Seeded demo job for Steadystride ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Intake — Margaret Ellison'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Home assessment — Harold Kim'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'home',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Balance Lab Basics for Everyday Confidence',
                'excerpt' => 'Small drills, big carryover.',
                'cover' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Steadystride trains weight shifts and recovery steps with coach spotting.',
            ],
            [
                'title' => 'Chair Strength Without Feeling Stuck',
                'excerpt' => 'Seated options still build power.',
                'cover' => 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1200&q=80',
                'body' => 'We scale stand-or-sit so energy days still count.',
            ],
            [
                'title' => 'What a Home Visit Assessment Covers',
                'excerpt' => 'Safety paths and starter plans.',
                'cover' => 'https://images.unsplash.com/photo-1581579438747-1dc4a2b3f0d0?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Assessments note transfers, furniture routes, and first-week exercises.',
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
            ['category' => 'issues', 'title' => 'Dizziness during balance drills', 'body' => "1. Stop and sit.
2. Tell the coach immediately.
3. Skip standing drills that day.
4. Discuss medical clearance before returning."],
            ['category' => 'issues', 'title' => 'Membership pause for travel or surgery', 'body' => "Request a pause with front desk; notes stay on your Steadystride member record."],
            ['category' => 'guides', 'title' => 'Prep for a Steadystride intake', 'body' => "1. Bring medication and doctor notes if relevant.
2. Wear stable shoes.
3. List goals (stairs, walking, balance).
4. Arrive 10 minutes early."],
            ['category' => 'guides', 'title' => 'From intake to ongoing membership', 'body' => "Intake.
Assessment notes.
Class pack or monthly.
Progress check.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add members.
2. Create program jobs.
3. Schedule classes.
4. Track gear kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: members, inventory, invoices, scheduling.
Staff: check-in and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Member cannot find class confirmation', 'body' => "Resend the appointment email and confirm the correct customer record."],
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