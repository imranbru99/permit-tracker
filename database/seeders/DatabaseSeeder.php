<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PermitTrackerRecord;
use App\Models\PermitTrackerParty;
use App\Models\PermitTrackerCash;
use App\Models\PermitTrackerCrew;
use App\Models\PermitTrackerSupply;
use App\Models\PermitTrackerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Primeyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8600000267',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@permit-tracker.test'],
            [
                'name' => 'Hana Tran Primeyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+86000002671',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@permit-tracker.test'],
            [
                'name' => 'Kenji Nguyen Primeyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+86000002672',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Primeyard',
            'legal_name' => 'Primeyard Permit Tracker',
            'tagline' => 'Permit Tracker in Shanghai',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'China',
            'city' => 'Shanghai',
            'currency' => 'CNY',
            'address' => '367 Nanjing Road, Shanghai, China',
            'timezone' => 'Asia/Shanghai',
            'locale' => 'zh_CN',
            'company_phone' => '+8600000267',
            'company_email' => 'hello@permit-tracker.test',
            'whatsapp' => '8600000267',
            'service_area' => 'Shanghai, China',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'PRIM-0267',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PermitTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Permit Tracker record 1 · Hana Tran Primeyard · Primeyard'],
            [
                'job_code' => 'Permit Tracker record 1 · Hana Tran Primeyard · Primeyard',
                'site_name' => 'Hana Tran Primeyard',
                'cost_to_date' => 313.00,
                'report_on' => '2026-12-25',
                'window_end' => '2026-12-25 08:15:00',
                'external_ref' => 'Shanghai External reference 1'
            ]
        );
        PermitTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Permit Tracker record 2 · Kenji Nguyen Primeyard · Primeyard'],
            [
                'job_code' => 'Permit Tracker record 2 · Kenji Nguyen Primeyard · Primeyard',
                'site_name' => 'Kenji Nguyen Primeyard',
                'cost_to_date' => 337.00,
                'report_on' => '2026-12-26',
                'window_end' => '2026-12-26 09:15:00',
                'external_ref' => 'Shanghai External reference 2'
            ]
        );
        PermitTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Permit Tracker record 3 · Mei Tran Primeyard · Primeyard'],
            [
                'job_code' => 'Permit Tracker record 3 · Mei Tran Primeyard · Primeyard',
                'site_name' => 'Mei Tran Primeyard',
                'cost_to_date' => 361.00,
                'report_on' => '2026-12-27',
                'window_end' => '2026-12-27 10:15:00',
                'external_ref' => 'Shanghai External reference 3'
            ]
        );
        PermitTrackerRecord::query()->updateOrCreate(
            ['job_code' => 'Permit Tracker record 4 · Sora Nguyen Primeyard · Primeyard'],
            [
                'job_code' => 'Permit Tracker record 4 · Sora Nguyen Primeyard · Primeyard',
                'site_name' => 'Sora Nguyen Primeyard',
                'cost_to_date' => 385.00,
                'report_on' => '2026-12-01',
                'window_end' => '2026-12-01 11:15:00',
                'external_ref' => 'Shanghai External reference 4'
            ]
        );
        PermitTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Permit Tracker party 1 · Minh Tran Primeyard · Primeyard'],
            [
                'account_name' => 'Permit Tracker party 1 · Minh Tran Primeyard · Primeyard',
                'contact_name' => 'Minh Tran Primeyard',
                'open_balance' => 324.00,
                'credit_ok' => true,
                'priority_band' => 'low',
                'balance_due' => 324.00
            ]
        );
        PermitTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Permit Tracker party 2 · Aya Nguyen Primeyard · Primeyard'],
            [
                'account_name' => 'Permit Tracker party 2 · Aya Nguyen Primeyard · Primeyard',
                'contact_name' => 'Aya Nguyen Primeyard',
                'open_balance' => 348.00,
                'credit_ok' => false,
                'priority_band' => 'normal',
                'balance_due' => 348.00
            ]
        );
        PermitTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Permit Tracker party 3 · Wei Tran Primeyard · Primeyard'],
            [
                'account_name' => 'Permit Tracker party 3 · Wei Tran Primeyard · Primeyard',
                'contact_name' => 'Wei Tran Primeyard',
                'open_balance' => 372.00,
                'credit_ok' => true,
                'priority_band' => 'high',
                'balance_due' => 372.00
            ]
        );
        PermitTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Permit Tracker party 4 · Haruto Nguyen Primeyard · Primeyard'],
            [
                'account_name' => 'Permit Tracker party 4 · Haruto Nguyen Primeyard · Primeyard',
                'contact_name' => 'Haruto Nguyen Primeyard',
                'open_balance' => 396.00,
                'credit_ok' => false,
                'priority_band' => 'urgent',
                'balance_due' => 396.00
            ]
        );
        PermitTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Permit Tracker cash 1 · Linh Tran Primeyard · Primeyard'],
            [
                'payer_name' => 'Permit Tracker cash 1 · Linh Tran Primeyard · Primeyard',
                'paid_amount' => 335.00,
                'method_name' => 'cash',
                'reference_code' => 'Shanghai Reference 1',
                'currency_code' => 'Shanghai Currency 1',
                'approved_flag' => true
            ]
        );
        PermitTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Permit Tracker cash 2 · Jiwoo Nguyen Primeyard · Primeyard'],
            [
                'payer_name' => 'Permit Tracker cash 2 · Jiwoo Nguyen Primeyard · Primeyard',
                'paid_amount' => 359.00,
                'method_name' => 'card',
                'reference_code' => 'Shanghai Reference 2',
                'currency_code' => 'Shanghai Currency 2',
                'approved_flag' => false
            ]
        );
        PermitTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Permit Tracker cash 3 · An Tran Primeyard · Primeyard'],
            [
                'payer_name' => 'Permit Tracker cash 3 · An Tran Primeyard · Primeyard',
                'paid_amount' => 383.00,
                'method_name' => 'transfer',
                'reference_code' => 'Shanghai Reference 3',
                'currency_code' => 'Shanghai Currency 3',
                'approved_flag' => true
            ]
        );
        PermitTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Permit Tracker cash 4 · Riku Nguyen Primeyard · Primeyard'],
            [
                'payer_name' => 'Permit Tracker cash 4 · Riku Nguyen Primeyard · Primeyard',
                'paid_amount' => 407.00,
                'method_name' => 'credit',
                'reference_code' => 'Shanghai Reference 4',
                'currency_code' => 'Shanghai Currency 4',
                'approved_flag' => false
            ]
        );
        PermitTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Permit Tracker crew 1 · Hana Tran Primeyard · Primeyard'],
            [
                'role_title' => 'Permit Tracker crew 1 · Hana Tran Primeyard · Primeyard',
                'active_crew' => true,
                'skill_name' => 'Hana Tran Primeyard',
                'review_on' => '2026-12-25',
                'overtime_ok' => true,
                'crew_note' => 'Permit Tracker crew 1 · Hana Tran Primeyard · Primeyard is a construction row for Primeyard in Shanghai, China. The amount on this row is 346.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.'
            ]
        );
        PermitTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Permit Tracker crew 2 · Kenji Nguyen Primeyard · Primeyard'],
            [
                'role_title' => 'Permit Tracker crew 2 · Kenji Nguyen Primeyard · Primeyard',
                'active_crew' => false,
                'skill_name' => 'Kenji Nguyen Primeyard',
                'review_on' => '2026-12-26',
                'overtime_ok' => false,
                'crew_note' => 'Permit Tracker crew 2 · Kenji Nguyen Primeyard · Primeyard is a construction row for Primeyard in Shanghai, China. The amount on this row is 370.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.'
            ]
        );
        PermitTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Permit Tracker crew 3 · Mei Tran Primeyard · Primeyard'],
            [
                'role_title' => 'Permit Tracker crew 3 · Mei Tran Primeyard · Primeyard',
                'active_crew' => true,
                'skill_name' => 'Mei Tran Primeyard',
                'review_on' => '2026-12-27',
                'overtime_ok' => true,
                'crew_note' => 'Permit Tracker crew 3 · Mei Tran Primeyard · Primeyard is a construction row for Primeyard in Shanghai, China. The amount on this row is 394.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.'
            ]
        );
        PermitTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Permit Tracker crew 4 · Sora Nguyen Primeyard · Primeyard'],
            [
                'role_title' => 'Permit Tracker crew 4 · Sora Nguyen Primeyard · Primeyard',
                'active_crew' => false,
                'skill_name' => 'Sora Nguyen Primeyard',
                'review_on' => '2026-12-01',
                'overtime_ok' => false,
                'crew_note' => 'Permit Tracker crew 4 · Sora Nguyen Primeyard · Primeyard is a construction row for Primeyard in Shanghai, China. The amount on this row is 418.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.'
            ]
        );
        PermitTrackerSupply::query()->updateOrCreate(
            ['sku_code' => 'Permit Tracker supply 1 · Minh Tran Primeyard · Primeyard'],
            [
                'sku_code' => 'Permit Tracker supply 1 · Minh Tran Primeyard · Primeyard',
                'pack_qty' => 89,
                'last_cost' => 357.00,
                'lead_days' => 89,
                'warehouse_name' => 'Minh Tran Primeyard',
                'currency_code' => 'Shanghai Currency 1'
            ]
        );
        PermitTrackerSupply::query()->updateOrCreate(
            ['sku_code' => 'Permit Tracker supply 2 · Aya Nguyen Primeyard · Primeyard'],
            [
                'sku_code' => 'Permit Tracker supply 2 · Aya Nguyen Primeyard · Primeyard',
                'pack_qty' => 4,
                'last_cost' => 381.00,
                'lead_days' => 4,
                'warehouse_name' => 'Aya Nguyen Primeyard',
                'currency_code' => 'Shanghai Currency 2'
            ]
        );
        PermitTrackerSupply::query()->updateOrCreate(
            ['sku_code' => 'Permit Tracker supply 3 · Wei Tran Primeyard · Primeyard'],
            [
                'sku_code' => 'Permit Tracker supply 3 · Wei Tran Primeyard · Primeyard',
                'pack_qty' => 9,
                'last_cost' => 405.00,
                'lead_days' => 9,
                'warehouse_name' => 'Wei Tran Primeyard',
                'currency_code' => 'Shanghai Currency 3'
            ]
        );
        PermitTrackerSupply::query()->updateOrCreate(
            ['sku_code' => 'Permit Tracker supply 4 · Haruto Nguyen Primeyard · Primeyard'],
            [
                'sku_code' => 'Permit Tracker supply 4 · Haruto Nguyen Primeyard · Primeyard',
                'pack_qty' => 14,
                'last_cost' => 429.00,
                'lead_days' => 14,
                'warehouse_name' => 'Haruto Nguyen Primeyard',
                'currency_code' => 'Shanghai Currency 4'
            ]
        );
        PermitTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Permit Tracker diary 1 · Linh Tran Primeyard · Primeyard'],
            [
                'owner_name' => 'Permit Tracker diary 1 · Linh Tran Primeyard · Primeyard',
                'follow_up_on' => '2026-12-25',
                'closed_flag' => true,
                'entry_body' => 'Permit Tracker diary 1 · Linh Tran Primeyard · Primeyard is a construction row for Primeyard in Shanghai, China. The amount on this row is 368.00 CNY. It belongs on the Diary · Primeyard book and is not reused by another application.',
                'diary_note' => 'Permit Tracker diary 1 · Linh Tran Primeyard · Primeyard is a construction row for Primeyard in Shanghai, China. The amount on this row is 368.00 CNY. It belongs on the Diary · Primeyard book and is not reused by another application.',
                'happened_at' => '2026-12-25 08:15:00'
            ]
        );
        PermitTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Permit Tracker diary 2 · Jiwoo Nguyen Primeyard · Primeyard'],
            [
                'owner_name' => 'Permit Tracker diary 2 · Jiwoo Nguyen Primeyard · Primeyard',
                'follow_up_on' => '2026-12-26',
                'closed_flag' => false,
                'entry_body' => 'Permit Tracker diary 2 · Jiwoo Nguyen Primeyard · Primeyard is a construction row for Primeyard in Shanghai, China. The amount on this row is 392.00 CNY. It belongs on the Diary · Primeyard book and is not reused by another application.',
                'diary_note' => 'Permit Tracker diary 2 · Jiwoo Nguyen Primeyard · Primeyard is a construction row for Primeyard in Shanghai, China. The amount on this row is 392.00 CNY. It belongs on the Diary · Primeyard book and is not reused by another application.',
                'happened_at' => '2026-12-26 09:15:00'
            ]
        );
        PermitTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Permit Tracker diary 3 · An Tran Primeyard · Primeyard'],
            [
                'owner_name' => 'Permit Tracker diary 3 · An Tran Primeyard · Primeyard',
                'follow_up_on' => '2026-12-27',
                'closed_flag' => true,
                'entry_body' => 'Permit Tracker diary 3 · An Tran Primeyard · Primeyard is a construction row for Primeyard in Shanghai, China. The amount on this row is 416.00 CNY. It belongs on the Diary · Primeyard book and is not reused by another application.',
                'diary_note' => 'Permit Tracker diary 3 · An Tran Primeyard · Primeyard is a construction row for Primeyard in Shanghai, China. The amount on this row is 416.00 CNY. It belongs on the Diary · Primeyard book and is not reused by another application.',
                'happened_at' => '2026-12-27 10:15:00'
            ]
        );
        PermitTrackerDiary::query()->updateOrCreate(
            ['owner_name' => 'Permit Tracker diary 4 · Riku Nguyen Primeyard · Primeyard'],
            [
                'owner_name' => 'Permit Tracker diary 4 · Riku Nguyen Primeyard · Primeyard',
                'follow_up_on' => '2026-12-01',
                'closed_flag' => false,
                'entry_body' => 'Permit Tracker diary 4 · Riku Nguyen Primeyard · Primeyard is a construction row for Primeyard in Shanghai, China. The amount on this row is 440.00 CNY. It belongs on the Diary · Primeyard book and is not reused by another application.',
                'diary_note' => 'Permit Tracker diary 4 · Riku Nguyen Primeyard · Primeyard is a construction row for Primeyard in Shanghai, China. The amount on this row is 440.00 CNY. It belongs on the Diary · Primeyard book and is not reused by another application.',
                'happened_at' => '2026-12-01 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'permit-tracker-open'],
            [
                'title' => 'How Primeyard opens Permit Tracker',
                'excerpt' => 'Primeyard keeps Permit Tracker on one screen so a construction team in Shanghai can see jobs, stock, and cash together.',
                'body' => 'Primeyard in Shanghai runs Permit Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'permit-tracker-monday'],
            [
                'title' => 'Permit Tracker Monday checklist',
                'category' => 'construction',
                'body' => 'Open Permit Tracker, then Money · Primeyard, then Diary · Primeyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
