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
                'phone' => '(089) 555-8604',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tumharborresearch.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(089) 555-8604',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@tumharborresearch.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(089) 555-8604',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Tumharbor Research Campus',
            'company_phone' => '(089) 555-8604',
            'company_email' => 'hello@tumharborresearch.example',
            'whatsapp' => '49895558604',
            'service_area' => 'Munich, Augsburg, Rosenheim, Ingolstadt & Upper Bavaria',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Diagnostic Intake', 'sku' => 'TMH-DIAG', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Math Coaching Pack (4 hrs)', 'sku' => 'TMH-MATH4', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'Reading Fluency Pack (4 hrs)', 'sku' => 'TMH-READ4', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'Homework Lab Seat (month)', 'sku' => 'TMH-LAB', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 189, 'stock_qty' => 999],
            ['name' => 'Small-Group Cohort Month', 'sku' => 'TMH-COH', 'category' => 'service', 'unit_cost' => 110, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Parent Progress Review', 'sku' => 'TMH-REV', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Workbook & Manipulative Kit', 'sku' => 'SUP-WB', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 48],
            ['name' => 'Graphing Calculator Loaner', 'sku' => 'SUP-CALC', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 22],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Park', 'email' => 'elena.park@example.com', 'phone' => '(089)55-4301', 'company' => null, 'city' => 'Munich', 'state' => 'DE', 'zip' => '00001', 'address' => '2100 Scholar St'],
            ['name' => 'Tumharbor Family Partners', 'email' => 'partners@tumharborresearch.example', 'phone' => '(089)55-4310', 'company' => 'Tumharbor Family Partners', 'city' => 'Munich', 'state' => 'DE', 'zip' => '00002', 'address' => '800 Learning Mall'],
            ['name' => 'Sofia Alvarez', 'email' => 'sofia.alvarez@example.com', 'phone' => '(089)55-4399', 'company' => null, 'city' => 'Nearby', 'state' => 'DE', 'zip' => '00003', 'address' => '380 A Ave'],
            ['name' => 'Jonah Reed', 'email' => 'jonah.reed@example.com', 'phone' => '(089)55-4188', 'company' => null, 'city' => 'Metro', 'state' => 'DE', 'zip' => '00004', 'address' => '150 E Main St'],
            ['name' => 'Priya Shah', 'email' => 'priya@tumharborresearch.org', 'phone' => '(089)55-4177', 'company' => 'Tumharbor Learning Co-op', 'city' => 'Munich', 'state' => 'DE', 'zip' => '00005', 'address' => '3200 Community Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Diagnostic + math plan — Park', 'service_type' => 'diagnostic', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 85],
            ['customer' => 1, 'title' => 'Homework lab — Family Partners', 'service_type' => 'homework', 'status' => 'in_progress', 'sq_ft' => 20, 'quoted_amount' => 1890],
            ['customer' => 2, 'title' => 'Reading pack — Alvarez', 'service_type' => 'reading', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 520],
            ['customer' => 3, 'title' => 'Math pack — Reed', 'service_type' => 'math', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 260, 'final_amount' => 260],
            ['customer' => 4, 'title' => 'Progress review — Shah co-op', 'service_type' => 'review', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 95],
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
                    'notes' => 'Seeded demo job for Tumharbor ERP.',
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
            ['title' => 'Skills check — Elena Park'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(16, 0),
                'ends_at' => now()->addDays(1)->setTime(17, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Homework lab — Family Partners'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'lab',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Skills Diagnostics Beat Guesswork Cohorts',
                'excerpt' => 'Mentor hours only help when they hit the right skill gap.',
                'cover' => 'https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tumharbor maps skills first so Munich learners get realistic week counts — not a one-size slogan.",
            ],
            [
                'title' => 'Lab Studios That Close Open Milestones',
                'excerpt' => 'Kickoff rituals matter more than unstructured lab nights.',
                'cover' => 'https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our labs log subject focus so parents see progress without nightly conflict.",
            ],
            [
                'title' => 'Sharing Notes With PIs Without Overwhelm',
                'excerpt' => 'Short cohort summaries beat long email threads.',
                'cover' => 'https://images.unsplash.com/photo-1521737710464-8b9f486343f4?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP session notes keep PI review packets visible for distributed teams.",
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
            ['category' => 'issues', 'title' => 'Graduate freezes during methods homework', 'body' => "1. Switch to untimed warm-ups.
2. Revisit last concept note.
3. Shorten the first problem set.
4. Log the win on the enrollment."],
            ['category' => 'issues', 'title' => 'Missed lab studio seat', 'body' => "Message staff; we mark attendance and offer a make-up seat when available."],
            ['category' => 'guides', 'title' => 'First two weeks after research intake', 'body' => "1. Confirm subject priorities.
2. Book a tutoring pack.
3. Schedule first homework lab.
4. Set a progress-review date."],
            ['category' => 'guides', 'title' => 'From intake to defense-ready milestones', 'body' => "Diagnostic.
Tutoring.
Homework labs.
Parent review.
Adjust plan.
Celebrate wins."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add learners.
2. Create tutoring jobs.
3. Schedule sessions/labs.
4. Track workbooks.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: learners, inventory, invoices, scheduling.
Staff: classroom and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Calculator loaner shows zero stock', 'body' => "Recount kits. Check open loaner rows. Adjust stock and re-link SKUs."],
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
    }
}
