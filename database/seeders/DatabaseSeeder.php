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
                'phone' => '(312) 555-0713',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@floorplate.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0713',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'brokers@floorplate.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0713',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Floorplate CRE',
            'company_phone' => '(312) 555-0713',
            'company_email' => 'hello@floorplate.example',
            'whatsapp' => '13125550713',
            'service_area' => 'Chicago Loop, River North, Fulton Market, O\'Hare & collar counties',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Tenant Search Retainer', 'sku' => 'FP-TEN', 'category' => 'service', 'unit_cost' => 500, 'unit_price' => 2500, 'stock_qty' => 999],
            ['name' => 'Landlord Listing Launch', 'sku' => 'FP-LL', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Industrial Tour Block', 'sku' => 'FP-IND', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 600, 'stock_qty' => 999],
            ['name' => 'Retail Placement Desk', 'sku' => 'FP-RET', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 900, 'stock_qty' => 999],
            ['name' => 'LOI Negotiation Support', 'sku' => 'FP-LOI', 'category' => 'service', 'unit_cost' => 300, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Lease Admin Kickoff', 'sku' => 'FP-ADM', 'category' => 'service', 'unit_cost' => 250, 'unit_price' => 750, 'stock_qty' => 999],
            ['name' => 'Market Comp Packet', 'sku' => 'FP-COMP', 'category' => 'service', 'unit_cost' => 100, 'unit_price' => 350, 'stock_qty' => 999],
            ['name' => 'Site Plan Print Kit', 'sku' => 'FP-PLAN', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 30],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Rachel Kim', 'email' => 'rachel@loopsoft.example', 'phone' => '(312) 555-4401', 'company' => 'LoopSoft HQ', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60601', 'address' => '200 E Randolph St'],
            ['name' => 'Omar Hassan', 'email' => 'omar@fultonlogistics.example', 'phone' => '(312) 555-4410', 'company' => 'Fulton Logistics', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60607', 'address' => '1000 W Fulton Market'],
            ['name' => 'Elena Rossi', 'email' => 'ops@rivernorthretail.example', 'phone' => '(312) 555-4499', 'company' => 'River North Retail Co', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60654', 'address' => '600 N Wells St'],
            ['name' => 'David Chen', 'email' => 'david.chen@example.com', 'phone' => '(312) 555-4188', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60606', 'address' => '233 S Wacker Dr'],
            ['name' => 'Priya Menon', 'email' => 'priya@ohareflex.example', 'phone' => '(847) 555-4177', 'company' => 'O\'Hare Flex Park', 'city' => 'Des Plaines', 'state' => 'IL', 'zip' => '60018', 'address' => '2200 E Devon Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Tenant search — LoopSoft 18k SF', 'service_type' => 'tenant', 'status' => 'scheduled', 'sq_ft' => 18000, 'quoted_amount' => 2500],
            ['customer' => 1, 'title' => 'Industrial search — Fulton Logistics', 'service_type' => 'industrial', 'status' => 'in_progress', 'sq_ft' => 45000, 'quoted_amount' => 600],
            ['customer' => 2, 'title' => 'Retail placement — River North', 'service_type' => 'retail', 'status' => 'quoted', 'sq_ft' => 3200, 'quoted_amount' => 900],
            ['customer' => 3, 'title' => 'LOI support — Chen flex suite', 'service_type' => 'loi', 'status' => 'completed', 'sq_ft' => 4500, 'quoted_amount' => 1200, 'final_amount' => 1200],
            ['customer' => 4, 'title' => 'Landlord listing — O\'Hare Flex Park', 'service_type' => 'landlord', 'status' => 'invoiced', 'sq_ft' => 120000, 'quoted_amount' => 1800, 'final_amount' => 1800],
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
                    'notes' => 'Seeded demo job for Floorplate ERP.',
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
            ['title' => 'Office tour — LoopSoft'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'tour',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Warehouse walk — Fulton Logistics'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'walkthrough',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Tour Notes Are the Real Comp Set',
                'excerpt' => 'Photos without notes waste a week.',
                'cover' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
                'body' => "Floorplate logs access, column spacing, and fit concerns after every tour.",
            ],
            [
                'title' => 'LOI Versions Stop Hallway Arguments',
                'excerpt' => 'Which draft are we on?',
                'cover' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Numbered counters keep legal kickoff honest.",
            ],
            [
                'title' => 'Lease Milestones After Signature',
                'excerpt' => 'Commencement is not automatic.',
                'cover' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kickoff tickets own TI and date tasks post-execution.",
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
            ['category' => 'issues', 'title' => 'LOI counter mismatch between parties', 'body' => "1. Open the LOI ticket.
2. Confirm version number.
3. Re-send agreed draft.
4. Log acknowledgment."],
            ['category' => 'issues', 'title' => 'Tour feedback never reached landlord', 'body' => "Update the listing deal with notes within 24 hours and notify the owner contact."],
            ['category' => 'guides', 'title' => 'Tenant search kickoff', 'body' => "1. Share headcount and SF range.
2. List must-have amenities.
3. Set tour windows.
4. Align on budget and term."],
            ['category' => 'guides', 'title' => 'From tour to LOI', 'body' => "Tour.
Notes.
Shortlist.
Proposal.
LOI draft.
Counter.
Agree."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a CRE deal.
3. Schedule tours.
4. Track site plan kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: deals, inventory, invoices, scheduling.
Staff: tour notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'SF pipeline total looks inflated', 'body' => "Close dead deals. Confirm sq_ft on active tickets. Remove duplicate listings."],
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
