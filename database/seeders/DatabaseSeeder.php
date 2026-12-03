<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessForecastRecord;
use App\Models\BusinessForecastParty;
use App\Models\BusinessForecastCash;
use App\Models\BusinessForecastCrew;
use App\Models\BusinessForecastSupply;
use App\Models\BusinessForecastDiary;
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
                'name' => 'Willowpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+21200000949',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-forecast.test'],
            [
                'name' => 'Amara Adebayo Willowpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+212000009491',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-forecast.test'],
            [
                'name' => 'Chika Abebe Willowpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+212000009492',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Willowpoint',
            'legal_name' => 'Willowpoint Business Forecast',
            'tagline' => 'Business Forecast in Casablanca',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Morocco',
            'city' => 'Casablanca',
            'currency' => 'MAD',
            'address' => '1049 Boulevard Zerktouni, Casablanca, Morocco',
            'timezone' => 'Africa/Casablanca',
            'locale' => 'fr_MA',
            'company_phone' => '+21200000949',
            'company_email' => 'hello@business-forecast.test',
            'whatsapp' => '21200000949',
            'service_area' => 'Casablanca, Morocco',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'WILL-0949',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessForecastRecord::query()->updateOrCreate(
            ['job_title' => 'Business Forecast record 1 · Amara Adebayo Willowpoint · Willowpoint'],
            [
                'job_title' => 'Business Forecast record 1 · Amara Adebayo Willowpoint · Willowpoint',
                'booked_for' => '2026-12-05 08:15:00',
                'due_on' => '2026-12-05',
                'finished' => true,
                'window_end' => '2026-12-05 08:15:00',
                'balance_due' => 3671.00
            ]
        );
        BusinessForecastRecord::query()->updateOrCreate(
            ['job_title' => 'Business Forecast record 2 · Chika Abebe Willowpoint · Willowpoint'],
            [
                'job_title' => 'Business Forecast record 2 · Chika Abebe Willowpoint · Willowpoint',
                'booked_for' => '2026-12-06 09:15:00',
                'due_on' => '2026-12-06',
                'finished' => false,
                'window_end' => '2026-12-06 09:15:00',
                'balance_due' => 3695.00
            ]
        );
        BusinessForecastRecord::query()->updateOrCreate(
            ['job_title' => 'Business Forecast record 3 · Kwame Adebayo Willowpoint · Willowpoint'],
            [
                'job_title' => 'Business Forecast record 3 · Kwame Adebayo Willowpoint · Willowpoint',
                'booked_for' => '2026-12-07 10:15:00',
                'due_on' => '2026-12-07',
                'finished' => true,
                'window_end' => '2026-12-07 10:15:00',
                'balance_due' => 3719.00
            ]
        );
        BusinessForecastRecord::query()->updateOrCreate(
            ['job_title' => 'Business Forecast record 4 · Amina Abebe Willowpoint · Willowpoint'],
            [
                'job_title' => 'Business Forecast record 4 · Amina Abebe Willowpoint · Willowpoint',
                'booked_for' => '2026-12-08 11:15:00',
                'due_on' => '2026-12-08',
                'finished' => false,
                'window_end' => '2026-12-08 11:15:00',
                'balance_due' => 3743.00
            ]
        );
        BusinessForecastParty::query()->updateOrCreate(
            ['account_name' => 'Business Forecast party 1 · Jelani Adebayo Willowpoint · Willowpoint'],
            [
                'account_name' => 'Business Forecast party 1 · Jelani Adebayo Willowpoint · Willowpoint',
                'phone_no' => 'Casablanca Phone 1',
                'city_name' => 'Jelani Adebayo Willowpoint',
                'opened_on' => '2026-12-05',
                'handler_name' => 'Jelani Adebayo Willowpoint',
                'source_name' => 'Jelani Adebayo Willowpoint'
            ]
        );
        BusinessForecastParty::query()->updateOrCreate(
            ['account_name' => 'Business Forecast party 2 · Zuri Abebe Willowpoint · Willowpoint'],
            [
                'account_name' => 'Business Forecast party 2 · Zuri Abebe Willowpoint · Willowpoint',
                'phone_no' => 'Casablanca Phone 2',
                'city_name' => 'Zuri Abebe Willowpoint',
                'opened_on' => '2026-12-06',
                'handler_name' => 'Zuri Abebe Willowpoint',
                'source_name' => 'Zuri Abebe Willowpoint'
            ]
        );
        BusinessForecastParty::query()->updateOrCreate(
            ['account_name' => 'Business Forecast party 3 · Kofi Adebayo Willowpoint · Willowpoint'],
            [
                'account_name' => 'Business Forecast party 3 · Kofi Adebayo Willowpoint · Willowpoint',
                'phone_no' => 'Casablanca Phone 3',
                'city_name' => 'Kofi Adebayo Willowpoint',
                'opened_on' => '2026-12-07',
                'handler_name' => 'Kofi Adebayo Willowpoint',
                'source_name' => 'Kofi Adebayo Willowpoint'
            ]
        );
        BusinessForecastParty::query()->updateOrCreate(
            ['account_name' => 'Business Forecast party 4 · Ayo Abebe Willowpoint · Willowpoint'],
            [
                'account_name' => 'Business Forecast party 4 · Ayo Abebe Willowpoint · Willowpoint',
                'phone_no' => 'Casablanca Phone 4',
                'city_name' => 'Ayo Abebe Willowpoint',
                'opened_on' => '2026-12-08',
                'handler_name' => 'Ayo Abebe Willowpoint',
                'source_name' => 'Ayo Abebe Willowpoint'
            ]
        );
        BusinessForecastCash::query()->updateOrCreate(
            ['money_title' => 'Business Forecast cash 1 · Imani Adebayo Willowpoint · Willowpoint'],
            [
                'money_title' => 'Business Forecast cash 1 · Imani Adebayo Willowpoint · Willowpoint',
                'payer_name' => 'Imani Adebayo Willowpoint',
                'due_on' => '2026-12-05',
                'tax_amount' => 3693.00,
                'money_state' => 'draft',
                'late_fee' => 3693.00
            ]
        );
        BusinessForecastCash::query()->updateOrCreate(
            ['money_title' => 'Business Forecast cash 2 · Thabo Abebe Willowpoint · Willowpoint'],
            [
                'money_title' => 'Business Forecast cash 2 · Thabo Abebe Willowpoint · Willowpoint',
                'payer_name' => 'Thabo Abebe Willowpoint',
                'due_on' => '2026-12-06',
                'tax_amount' => 3717.00,
                'money_state' => 'sent',
                'late_fee' => 3717.00
            ]
        );
        BusinessForecastCash::query()->updateOrCreate(
            ['money_title' => 'Business Forecast cash 3 · Nia Adebayo Willowpoint · Willowpoint'],
            [
                'money_title' => 'Business Forecast cash 3 · Nia Adebayo Willowpoint · Willowpoint',
                'payer_name' => 'Nia Adebayo Willowpoint',
                'due_on' => '2026-12-07',
                'tax_amount' => 3741.00,
                'money_state' => 'partial',
                'late_fee' => 3741.00
            ]
        );
        BusinessForecastCash::query()->updateOrCreate(
            ['money_title' => 'Business Forecast cash 4 · Sefu Abebe Willowpoint · Willowpoint'],
            [
                'money_title' => 'Business Forecast cash 4 · Sefu Abebe Willowpoint · Willowpoint',
                'payer_name' => 'Sefu Abebe Willowpoint',
                'due_on' => '2026-12-08',
                'tax_amount' => 3765.00,
                'money_state' => 'paid',
                'late_fee' => 3765.00
            ]
        );
        BusinessForecastCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Forecast crew 1 · Amara Adebayo Willowpoint · Willowpoint'],
            [
                'crew_name' => 'Business Forecast crew 1 · Amara Adebayo Willowpoint · Willowpoint',
                'role_title' => 'Casablanca Role title 1',
                'hourly_rate' => 3704.00,
                'review_on' => '2026-12-05',
                'crew_note' => 'Business Forecast crew 1 · Amara Adebayo Willowpoint · Willowpoint is a local business row for Willowpoint in Casablanca, Morocco. The amount on this row is 3704.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'emergency_name' => 'Amara Adebayo Willowpoint'
            ]
        );
        BusinessForecastCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Forecast crew 2 · Chika Abebe Willowpoint · Willowpoint'],
            [
                'crew_name' => 'Business Forecast crew 2 · Chika Abebe Willowpoint · Willowpoint',
                'role_title' => 'Casablanca Role title 2',
                'hourly_rate' => 3728.00,
                'review_on' => '2026-12-06',
                'crew_note' => 'Business Forecast crew 2 · Chika Abebe Willowpoint · Willowpoint is a local business row for Willowpoint in Casablanca, Morocco. The amount on this row is 3728.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'emergency_name' => 'Chika Abebe Willowpoint'
            ]
        );
        BusinessForecastCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Forecast crew 3 · Kwame Adebayo Willowpoint · Willowpoint'],
            [
                'crew_name' => 'Business Forecast crew 3 · Kwame Adebayo Willowpoint · Willowpoint',
                'role_title' => 'Casablanca Role title 3',
                'hourly_rate' => 3752.00,
                'review_on' => '2026-12-07',
                'crew_note' => 'Business Forecast crew 3 · Kwame Adebayo Willowpoint · Willowpoint is a local business row for Willowpoint in Casablanca, Morocco. The amount on this row is 3752.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'emergency_name' => 'Kwame Adebayo Willowpoint'
            ]
        );
        BusinessForecastCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Forecast crew 4 · Amina Abebe Willowpoint · Willowpoint'],
            [
                'crew_name' => 'Business Forecast crew 4 · Amina Abebe Willowpoint · Willowpoint',
                'role_title' => 'Casablanca Role title 4',
                'hourly_rate' => 3776.00,
                'review_on' => '2026-12-08',
                'crew_note' => 'Business Forecast crew 4 · Amina Abebe Willowpoint · Willowpoint is a local business row for Willowpoint in Casablanca, Morocco. The amount on this row is 3776.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'emergency_name' => 'Amina Abebe Willowpoint'
            ]
        );
        BusinessForecastSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Forecast supply 1 · Jelani Adebayo Willowpoint · Willowpoint'],
            [
                'supplier_name' => 'Business Forecast supply 1 · Jelani Adebayo Willowpoint · Willowpoint',
                'item_name' => 'Jelani Adebayo Willowpoint',
                'last_cost' => 3715.00,
                'contact_name' => 'Jelani Adebayo Willowpoint',
                'contract_until' => '2026-12-05',
                'tax_number' => 'Casablanca Tax number 1'
            ]
        );
        BusinessForecastSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Forecast supply 2 · Zuri Abebe Willowpoint · Willowpoint'],
            [
                'supplier_name' => 'Business Forecast supply 2 · Zuri Abebe Willowpoint · Willowpoint',
                'item_name' => 'Zuri Abebe Willowpoint',
                'last_cost' => 3739.00,
                'contact_name' => 'Zuri Abebe Willowpoint',
                'contract_until' => '2026-12-06',
                'tax_number' => 'Casablanca Tax number 2'
            ]
        );
        BusinessForecastSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Forecast supply 3 · Kofi Adebayo Willowpoint · Willowpoint'],
            [
                'supplier_name' => 'Business Forecast supply 3 · Kofi Adebayo Willowpoint · Willowpoint',
                'item_name' => 'Kofi Adebayo Willowpoint',
                'last_cost' => 3763.00,
                'contact_name' => 'Kofi Adebayo Willowpoint',
                'contract_until' => '2026-12-07',
                'tax_number' => 'Casablanca Tax number 3'
            ]
        );
        BusinessForecastSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Forecast supply 4 · Ayo Abebe Willowpoint · Willowpoint'],
            [
                'supplier_name' => 'Business Forecast supply 4 · Ayo Abebe Willowpoint · Willowpoint',
                'item_name' => 'Ayo Abebe Willowpoint',
                'last_cost' => 3787.00,
                'contact_name' => 'Ayo Abebe Willowpoint',
                'contract_until' => '2026-12-08',
                'tax_number' => 'Casablanca Tax number 4'
            ]
        );
        BusinessForecastDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Forecast diary 1 · Imani Adebayo Willowpoint · Willowpoint'],
            [
                'entry_title' => 'Business Forecast diary 1 · Imani Adebayo Willowpoint · Willowpoint',
                'happened_on' => '2026-12-05',
                'follow_up_on' => '2026-12-05',
                'severity' => 'info',
                'next_step' => 'Casablanca Next step 1',
                'diary_note' => 'Business Forecast diary 1 · Imani Adebayo Willowpoint · Willowpoint is a local business row for Willowpoint in Casablanca, Morocco. The amount on this row is 3726.00 MAD. It belongs on the Diary · Willowpoint book and is not reused by another application.'
            ]
        );
        BusinessForecastDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Forecast diary 2 · Thabo Abebe Willowpoint · Willowpoint'],
            [
                'entry_title' => 'Business Forecast diary 2 · Thabo Abebe Willowpoint · Willowpoint',
                'happened_on' => '2026-12-06',
                'follow_up_on' => '2026-12-06',
                'severity' => 'watch',
                'next_step' => 'Casablanca Next step 2',
                'diary_note' => 'Business Forecast diary 2 · Thabo Abebe Willowpoint · Willowpoint is a local business row for Willowpoint in Casablanca, Morocco. The amount on this row is 3750.00 MAD. It belongs on the Diary · Willowpoint book and is not reused by another application.'
            ]
        );
        BusinessForecastDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Forecast diary 3 · Nia Adebayo Willowpoint · Willowpoint'],
            [
                'entry_title' => 'Business Forecast diary 3 · Nia Adebayo Willowpoint · Willowpoint',
                'happened_on' => '2026-12-07',
                'follow_up_on' => '2026-12-07',
                'severity' => 'act',
                'next_step' => 'Casablanca Next step 3',
                'diary_note' => 'Business Forecast diary 3 · Nia Adebayo Willowpoint · Willowpoint is a local business row for Willowpoint in Casablanca, Morocco. The amount on this row is 3774.00 MAD. It belongs on the Diary · Willowpoint book and is not reused by another application.'
            ]
        );
        BusinessForecastDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Forecast diary 4 · Sefu Abebe Willowpoint · Willowpoint'],
            [
                'entry_title' => 'Business Forecast diary 4 · Sefu Abebe Willowpoint · Willowpoint',
                'happened_on' => '2026-12-08',
                'follow_up_on' => '2026-12-08',
                'severity' => 'stop',
                'next_step' => 'Casablanca Next step 4',
                'diary_note' => 'Business Forecast diary 4 · Sefu Abebe Willowpoint · Willowpoint is a local business row for Willowpoint in Casablanca, Morocco. The amount on this row is 3798.00 MAD. It belongs on the Diary · Willowpoint book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-forecast-open'],
            [
                'title' => 'How Willowpoint opens Business Forecast',
                'excerpt' => 'Open Willowpoint when the desk in Casablanca needs Business Forecast handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Willowpoint in Casablanca runs Business Forecast from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-forecast-monday'],
            [
                'title' => 'Business Forecast Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Forecast, then Money · Willowpoint, then Diary · Willowpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
