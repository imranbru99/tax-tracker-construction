<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TaxTrackerConstructionRecord;
use App\Models\TaxTrackerConstructionParty;
use App\Models\TaxTrackerConstructionCash;
use App\Models\TaxTrackerConstructionCrew;
use App\Models\TaxTrackerConstructionSupply;
use App\Models\TaxTrackerConstructionDiary;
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
                'name' => 'Yarrowforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3100000250',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tax-tracker-construction.test'],
            [
                'name' => 'Elena Horvat Yarrowforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+31000002501',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@tax-tracker-construction.test'],
            [
                'name' => 'Jonas Silva Yarrowforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+31000002502',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Yarrowforge',
            'legal_name' => 'Yarrowforge Tax Tracker Construction',
            'tagline' => 'Tax Tracker Construction in Amsterdam',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'currency' => 'EUR',
            'address' => '350 Damrak, Amsterdam, Netherlands',
            'timezone' => 'Europe/Amsterdam',
            'locale' => 'nl_NL',
            'company_phone' => '+3100000250',
            'company_email' => 'hello@tax-tracker-construction.test',
            'whatsapp' => '3100000250',
            'service_area' => 'Amsterdam, Netherlands',
            'tax_name' => 'BTW',
            'tax_rate' => '21',
            'invoice_prefix' => 'YARR-0250',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TaxTrackerConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Tax Tracker Construction record 1 · Elena Horvat Yarrowforge · Yarrowforge'],
            [
                'job_code' => 'Tax Tracker Construction record 1 · Elena Horvat Yarrowforge · Yarrowforge',
                'site_name' => 'Elena Horvat Yarrowforge',
                'percent_done' => 72,
                'window_start' => '2026-12-08 08:15:00',
                'external_ref' => 'Amsterdam External reference 1',
                'sequence_no' => 72
            ]
        );
        TaxTrackerConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Tax Tracker Construction record 2 · Jonas Silva Yarrowforge · Yarrowforge'],
            [
                'job_code' => 'Tax Tracker Construction record 2 · Jonas Silva Yarrowforge · Yarrowforge',
                'site_name' => 'Jonas Silva Yarrowforge',
                'percent_done' => 77,
                'window_start' => '2026-12-09 09:15:00',
                'external_ref' => 'Amsterdam External reference 2',
                'sequence_no' => 77
            ]
        );
        TaxTrackerConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Tax Tracker Construction record 3 · Ines Horvat Yarrowforge · Yarrowforge'],
            [
                'job_code' => 'Tax Tracker Construction record 3 · Ines Horvat Yarrowforge · Yarrowforge',
                'site_name' => 'Ines Horvat Yarrowforge',
                'percent_done' => 82,
                'window_start' => '2026-12-10 10:15:00',
                'external_ref' => 'Amsterdam External reference 3',
                'sequence_no' => 82
            ]
        );
        TaxTrackerConstructionRecord::query()->updateOrCreate(
            ['job_code' => 'Tax Tracker Construction record 4 · Hugo Silva Yarrowforge · Yarrowforge'],
            [
                'job_code' => 'Tax Tracker Construction record 4 · Hugo Silva Yarrowforge · Yarrowforge',
                'site_name' => 'Hugo Silva Yarrowforge',
                'percent_done' => 87,
                'window_start' => '2026-12-11 11:15:00',
                'external_ref' => 'Amsterdam External reference 4',
                'sequence_no' => 87
            ]
        );
        TaxTrackerConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Tax Tracker Construction party 1 · Greta Horvat Yarrowforge · Yarrowforge'],
            [
                'account_name' => 'Tax Tracker Construction party 1 · Greta Horvat Yarrowforge · Yarrowforge',
                'contact_name' => 'Greta Horvat Yarrowforge',
                'open_balance' => 4801.00,
                'since_on' => '2026-12-08',
                'account_note' => 'Tax Tracker Construction party 1 · Greta Horvat Yarrowforge · Yarrowforge is a construction row for Yarrowforge in Amsterdam, Netherlands. The amount on this row is 4801.00 EUR. It belongs on the Accounts · Tax Tracker Construction book and is not reused by another application.',
                'sequence_no' => 72
            ]
        );
        TaxTrackerConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Tax Tracker Construction party 2 · Luca Silva Yarrowforge · Yarrowforge'],
            [
                'account_name' => 'Tax Tracker Construction party 2 · Luca Silva Yarrowforge · Yarrowforge',
                'contact_name' => 'Luca Silva Yarrowforge',
                'open_balance' => 4825.00,
                'since_on' => '2026-12-09',
                'account_note' => 'Tax Tracker Construction party 2 · Luca Silva Yarrowforge · Yarrowforge is a construction row for Yarrowforge in Amsterdam, Netherlands. The amount on this row is 4825.00 EUR. It belongs on the Accounts · Tax Tracker Construction book and is not reused by another application.',
                'sequence_no' => 77
            ]
        );
        TaxTrackerConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Tax Tracker Construction party 3 · Freya Horvat Yarrowforge · Yarrowforge'],
            [
                'account_name' => 'Tax Tracker Construction party 3 · Freya Horvat Yarrowforge · Yarrowforge',
                'contact_name' => 'Freya Horvat Yarrowforge',
                'open_balance' => 49.00,
                'since_on' => '2026-12-10',
                'account_note' => 'Tax Tracker Construction party 3 · Freya Horvat Yarrowforge · Yarrowforge is a construction row for Yarrowforge in Amsterdam, Netherlands. The amount on this row is 49.00 EUR. It belongs on the Accounts · Tax Tracker Construction book and is not reused by another application.',
                'sequence_no' => 82
            ]
        );
        TaxTrackerConstructionParty::query()->updateOrCreate(
            ['account_name' => 'Tax Tracker Construction party 4 · Mateo Silva Yarrowforge · Yarrowforge'],
            [
                'account_name' => 'Tax Tracker Construction party 4 · Mateo Silva Yarrowforge · Yarrowforge',
                'contact_name' => 'Mateo Silva Yarrowforge',
                'open_balance' => 73.00,
                'since_on' => '2026-12-11',
                'account_note' => 'Tax Tracker Construction party 4 · Mateo Silva Yarrowforge · Yarrowforge is a construction row for Yarrowforge in Amsterdam, Netherlands. The amount on this row is 73.00 EUR. It belongs on the Accounts · Tax Tracker Construction book and is not reused by another application.',
                'sequence_no' => 87
            ]
        );
        TaxTrackerConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Tax Tracker Construction cash 1 · Clara Horvat Yarrowforge · Yarrowforge'],
            [
                'payer_name' => 'Tax Tracker Construction cash 1 · Clara Horvat Yarrowforge · Yarrowforge',
                'net_amount' => 4812.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-08',
                'late_fee' => 4812.00,
                'approved_flag' => true
            ]
        );
        TaxTrackerConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Tax Tracker Construction cash 2 · Soren Silva Yarrowforge · Yarrowforge'],
            [
                'payer_name' => 'Tax Tracker Construction cash 2 · Soren Silva Yarrowforge · Yarrowforge',
                'net_amount' => 4836.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-09',
                'late_fee' => 4836.00,
                'approved_flag' => false
            ]
        );
        TaxTrackerConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Tax Tracker Construction cash 3 · Petra Horvat Yarrowforge · Yarrowforge'],
            [
                'payer_name' => 'Tax Tracker Construction cash 3 · Petra Horvat Yarrowforge · Yarrowforge',
                'net_amount' => 60.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-10',
                'late_fee' => 60.00,
                'approved_flag' => true
            ]
        );
        TaxTrackerConstructionCash::query()->updateOrCreate(
            ['payer_name' => 'Tax Tracker Construction cash 4 · Nolan Silva Yarrowforge · Yarrowforge'],
            [
                'payer_name' => 'Tax Tracker Construction cash 4 · Nolan Silva Yarrowforge · Yarrowforge',
                'net_amount' => 84.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-11',
                'late_fee' => 84.00,
                'approved_flag' => false
            ]
        );
        TaxTrackerConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Tax Tracker Construction crew 1 · Elena Horvat Yarrowforge · Yarrowforge'],
            [
                'role_title' => 'Tax Tracker Construction crew 1 · Elena Horvat Yarrowforge · Yarrowforge',
                'hired_on' => '2026-12-08',
                'hours_week' => 72,
                'crew_note' => 'Tax Tracker Construction crew 1 · Elena Horvat Yarrowforge · Yarrowforge is a construction row for Yarrowforge in Amsterdam, Netherlands. The amount on this row is 4823.00 EUR. It belongs on the Crew · Amsterdam book and is not reused by another application.',
                'emergency_name' => 'Elena Horvat Yarrowforge',
                'language_name' => 'Elena Horvat Yarrowforge'
            ]
        );
        TaxTrackerConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Tax Tracker Construction crew 2 · Jonas Silva Yarrowforge · Yarrowforge'],
            [
                'role_title' => 'Tax Tracker Construction crew 2 · Jonas Silva Yarrowforge · Yarrowforge',
                'hired_on' => '2026-12-09',
                'hours_week' => 77,
                'crew_note' => 'Tax Tracker Construction crew 2 · Jonas Silva Yarrowforge · Yarrowforge is a construction row for Yarrowforge in Amsterdam, Netherlands. The amount on this row is 47.00 EUR. It belongs on the Crew · Amsterdam book and is not reused by another application.',
                'emergency_name' => 'Jonas Silva Yarrowforge',
                'language_name' => 'Jonas Silva Yarrowforge'
            ]
        );
        TaxTrackerConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Tax Tracker Construction crew 3 · Ines Horvat Yarrowforge · Yarrowforge'],
            [
                'role_title' => 'Tax Tracker Construction crew 3 · Ines Horvat Yarrowforge · Yarrowforge',
                'hired_on' => '2026-12-10',
                'hours_week' => 82,
                'crew_note' => 'Tax Tracker Construction crew 3 · Ines Horvat Yarrowforge · Yarrowforge is a construction row for Yarrowforge in Amsterdam, Netherlands. The amount on this row is 71.00 EUR. It belongs on the Crew · Amsterdam book and is not reused by another application.',
                'emergency_name' => 'Ines Horvat Yarrowforge',
                'language_name' => 'Ines Horvat Yarrowforge'
            ]
        );
        TaxTrackerConstructionCrew::query()->updateOrCreate(
            ['role_title' => 'Tax Tracker Construction crew 4 · Hugo Silva Yarrowforge · Yarrowforge'],
            [
                'role_title' => 'Tax Tracker Construction crew 4 · Hugo Silva Yarrowforge · Yarrowforge',
                'hired_on' => '2026-12-11',
                'hours_week' => 87,
                'crew_note' => 'Tax Tracker Construction crew 4 · Hugo Silva Yarrowforge · Yarrowforge is a construction row for Yarrowforge in Amsterdam, Netherlands. The amount on this row is 95.00 EUR. It belongs on the Crew · Amsterdam book and is not reused by another application.',
                'emergency_name' => 'Hugo Silva Yarrowforge',
                'language_name' => 'Hugo Silva Yarrowforge'
            ]
        );
        TaxTrackerConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Tax Tracker Construction supply 1 · Greta Horvat Yarrowforge · Yarrowforge'],
            [
                'item_name' => 'Tax Tracker Construction supply 1 · Greta Horvat Yarrowforge · Yarrowforge',
                'next_delivery' => '2026-12-08',
                'preferred' => true,
                'contact_name' => 'Greta Horvat Yarrowforge',
                'min_order' => 72,
                'tax_number' => 'Amsterdam Tax number 1'
            ]
        );
        TaxTrackerConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Tax Tracker Construction supply 2 · Luca Silva Yarrowforge · Yarrowforge'],
            [
                'item_name' => 'Tax Tracker Construction supply 2 · Luca Silva Yarrowforge · Yarrowforge',
                'next_delivery' => '2026-12-09',
                'preferred' => false,
                'contact_name' => 'Luca Silva Yarrowforge',
                'min_order' => 77,
                'tax_number' => 'Amsterdam Tax number 2'
            ]
        );
        TaxTrackerConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Tax Tracker Construction supply 3 · Freya Horvat Yarrowforge · Yarrowforge'],
            [
                'item_name' => 'Tax Tracker Construction supply 3 · Freya Horvat Yarrowforge · Yarrowforge',
                'next_delivery' => '2026-12-10',
                'preferred' => true,
                'contact_name' => 'Freya Horvat Yarrowforge',
                'min_order' => 82,
                'tax_number' => 'Amsterdam Tax number 3'
            ]
        );
        TaxTrackerConstructionSupply::query()->updateOrCreate(
            ['item_name' => 'Tax Tracker Construction supply 4 · Mateo Silva Yarrowforge · Yarrowforge'],
            [
                'item_name' => 'Tax Tracker Construction supply 4 · Mateo Silva Yarrowforge · Yarrowforge',
                'next_delivery' => '2026-12-11',
                'preferred' => false,
                'contact_name' => 'Mateo Silva Yarrowforge',
                'min_order' => 87,
                'tax_number' => 'Amsterdam Tax number 4'
            ]
        );
        TaxTrackerConstructionDiary::query()->updateOrCreate(
            ['witness_name' => 'Tax Tracker Construction diary 1 · Clara Horvat Yarrowforge · Yarrowforge'],
            [
                'witness_name' => 'Tax Tracker Construction diary 1 · Clara Horvat Yarrowforge · Yarrowforge',
                'cost_impact' => 45.00,
                'public_flag' => true,
                'happened_on' => '2026-12-08',
                'entry_body' => 'Tax Tracker Construction diary 1 · Clara Horvat Yarrowforge · Yarrowforge is a construction row for Yarrowforge in Amsterdam, Netherlands. The amount on this row is 45.00 EUR. It belongs on the Diary · Yarrowforge book and is not reused by another application.',
                'severity' => 'info'
            ]
        );
        TaxTrackerConstructionDiary::query()->updateOrCreate(
            ['witness_name' => 'Tax Tracker Construction diary 2 · Soren Silva Yarrowforge · Yarrowforge'],
            [
                'witness_name' => 'Tax Tracker Construction diary 2 · Soren Silva Yarrowforge · Yarrowforge',
                'cost_impact' => 69.00,
                'public_flag' => false,
                'happened_on' => '2026-12-09',
                'entry_body' => 'Tax Tracker Construction diary 2 · Soren Silva Yarrowforge · Yarrowforge is a construction row for Yarrowforge in Amsterdam, Netherlands. The amount on this row is 69.00 EUR. It belongs on the Diary · Yarrowforge book and is not reused by another application.',
                'severity' => 'watch'
            ]
        );
        TaxTrackerConstructionDiary::query()->updateOrCreate(
            ['witness_name' => 'Tax Tracker Construction diary 3 · Petra Horvat Yarrowforge · Yarrowforge'],
            [
                'witness_name' => 'Tax Tracker Construction diary 3 · Petra Horvat Yarrowforge · Yarrowforge',
                'cost_impact' => 93.00,
                'public_flag' => true,
                'happened_on' => '2026-12-10',
                'entry_body' => 'Tax Tracker Construction diary 3 · Petra Horvat Yarrowforge · Yarrowforge is a construction row for Yarrowforge in Amsterdam, Netherlands. The amount on this row is 93.00 EUR. It belongs on the Diary · Yarrowforge book and is not reused by another application.',
                'severity' => 'act'
            ]
        );
        TaxTrackerConstructionDiary::query()->updateOrCreate(
            ['witness_name' => 'Tax Tracker Construction diary 4 · Nolan Silva Yarrowforge · Yarrowforge'],
            [
                'witness_name' => 'Tax Tracker Construction diary 4 · Nolan Silva Yarrowforge · Yarrowforge',
                'cost_impact' => 117.00,
                'public_flag' => false,
                'happened_on' => '2026-12-11',
                'entry_body' => 'Tax Tracker Construction diary 4 · Nolan Silva Yarrowforge · Yarrowforge is a construction row for Yarrowforge in Amsterdam, Netherlands. The amount on this row is 117.00 EUR. It belongs on the Diary · Yarrowforge book and is not reused by another application.',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'tax-tracker-construction-open'],
            [
                'title' => 'How Yarrowforge opens Tax Tracker Construction',
                'excerpt' => 'In Amsterdam, Yarrowforge runs Tax Tracker Construction as the daily book of the site, from the first quote to the paid invoice.',
                'body' => 'Yarrowforge in Amsterdam runs Tax Tracker Construction from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'tax-tracker-construction-monday'],
            [
                'title' => 'Tax Tracker Construction Monday checklist',
                'category' => 'construction',
                'body' => 'Open Tax Tracker Construction, then Money · Yarrowforge, then Diary · Yarrowforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
