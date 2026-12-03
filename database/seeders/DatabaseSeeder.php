<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FileSharingSalonRecord;
use App\Models\FileSharingSalonParty;
use App\Models\FileSharingSalonCash;
use App\Models\FileSharingSalonCrew;
use App\Models\FileSharingSalonSupply;
use App\Models\FileSharingSalonDiary;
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
                'name' => 'Lumenloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35300000704',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@file-sharing-salon.test'],
            [
                'name' => 'Elena Moreau Lumenloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+353000007041',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@file-sharing-salon.test'],
            [
                'name' => 'Jonas Costa Lumenloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+353000007042',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenloft',
            'legal_name' => 'Lumenloft File Sharing Salon',
            'tagline' => 'File Sharing Salon in Dublin',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ireland',
            'city' => 'Dublin',
            'currency' => 'EUR',
            'address' => '804 Grafton Street, Dublin, Ireland',
            'timezone' => 'Europe/Dublin',
            'locale' => 'en_IE',
            'company_phone' => '+35300000704',
            'company_email' => 'hello@file-sharing-salon.test',
            'whatsapp' => '35300000704',
            'service_area' => 'Dublin, Ireland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'LUME-0704',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FileSharingSalonRecord::query()->updateOrCreate(
            ['service_name' => 'File Sharing Salon record 1 · Elena Moreau Lumenloft · Lumenloft'],
            [
                'service_name' => 'File Sharing Salon record 1 · Elena Moreau Lumenloft · Lumenloft',
                'stylist_name' => 'Elena Moreau Lumenloft',
                'retail_added' => true,
                'opened_on' => '2026-12-03',
                'quantity_count' => 76,
                'tax_amount' => 3816.00
            ]
        );
        FileSharingSalonRecord::query()->updateOrCreate(
            ['service_name' => 'File Sharing Salon record 2 · Jonas Costa Lumenloft · Lumenloft'],
            [
                'service_name' => 'File Sharing Salon record 2 · Jonas Costa Lumenloft · Lumenloft',
                'stylist_name' => 'Jonas Costa Lumenloft',
                'retail_added' => false,
                'opened_on' => '2026-12-04',
                'quantity_count' => 81,
                'tax_amount' => 3840.00
            ]
        );
        FileSharingSalonRecord::query()->updateOrCreate(
            ['service_name' => 'File Sharing Salon record 3 · Ines Moreau Lumenloft · Lumenloft'],
            [
                'service_name' => 'File Sharing Salon record 3 · Ines Moreau Lumenloft · Lumenloft',
                'stylist_name' => 'Ines Moreau Lumenloft',
                'retail_added' => true,
                'opened_on' => '2026-12-05',
                'quantity_count' => 86,
                'tax_amount' => 3864.00
            ]
        );
        FileSharingSalonRecord::query()->updateOrCreate(
            ['service_name' => 'File Sharing Salon record 4 · Hugo Costa Lumenloft · Lumenloft'],
            [
                'service_name' => 'File Sharing Salon record 4 · Hugo Costa Lumenloft · Lumenloft',
                'stylist_name' => 'Hugo Costa Lumenloft',
                'retail_added' => false,
                'opened_on' => '2026-12-06',
                'quantity_count' => 91,
                'tax_amount' => 3888.00
            ]
        );
        FileSharingSalonParty::query()->updateOrCreate(
            ['account_name' => 'File Sharing Salon party 1 · Greta Moreau Lumenloft · Lumenloft'],
            [
                'account_name' => 'File Sharing Salon party 1 · Greta Moreau Lumenloft · Lumenloft',
                'contact_name' => 'Greta Moreau Lumenloft',
                'opened_on' => '2026-12-03',
                'priority_band' => 'low',
                'window_end' => '2026-12-03 08:15:00',
                'external_ref' => 'Dublin External reference 1'
            ]
        );
        FileSharingSalonParty::query()->updateOrCreate(
            ['account_name' => 'File Sharing Salon party 2 · Luca Costa Lumenloft · Lumenloft'],
            [
                'account_name' => 'File Sharing Salon party 2 · Luca Costa Lumenloft · Lumenloft',
                'contact_name' => 'Luca Costa Lumenloft',
                'opened_on' => '2026-12-04',
                'priority_band' => 'normal',
                'window_end' => '2026-12-04 09:15:00',
                'external_ref' => 'Dublin External reference 2'
            ]
        );
        FileSharingSalonParty::query()->updateOrCreate(
            ['account_name' => 'File Sharing Salon party 3 · Freya Moreau Lumenloft · Lumenloft'],
            [
                'account_name' => 'File Sharing Salon party 3 · Freya Moreau Lumenloft · Lumenloft',
                'contact_name' => 'Freya Moreau Lumenloft',
                'opened_on' => '2026-12-05',
                'priority_band' => 'high',
                'window_end' => '2026-12-05 10:15:00',
                'external_ref' => 'Dublin External reference 3'
            ]
        );
        FileSharingSalonParty::query()->updateOrCreate(
            ['account_name' => 'File Sharing Salon party 4 · Mateo Costa Lumenloft · Lumenloft'],
            [
                'account_name' => 'File Sharing Salon party 4 · Mateo Costa Lumenloft · Lumenloft',
                'contact_name' => 'Mateo Costa Lumenloft',
                'opened_on' => '2026-12-06',
                'priority_band' => 'urgent',
                'window_end' => '2026-12-06 11:15:00',
                'external_ref' => 'Dublin External reference 4'
            ]
        );
        FileSharingSalonCash::query()->updateOrCreate(
            ['payer_name' => 'File Sharing Salon cash 1 · Clara Moreau Lumenloft · Lumenloft'],
            [
                'payer_name' => 'File Sharing Salon cash 1 · Clara Moreau Lumenloft · Lumenloft',
                'due_on' => '2026-12-03',
                'chase_on' => '2026-12-03',
                'currency_code' => 'Dublin Currency 1',
                'late_fee' => 3838.00,
                'money_note' => 'File Sharing Salon cash 1 · Clara Moreau Lumenloft · Lumenloft is a salon and wellness row for Lumenloft in Dublin, Ireland. The amount on this row is 3838.00 EUR. It belongs on the Money · Lumenloft book and is not reused by another application.'
            ]
        );
        FileSharingSalonCash::query()->updateOrCreate(
            ['payer_name' => 'File Sharing Salon cash 2 · Soren Costa Lumenloft · Lumenloft'],
            [
                'payer_name' => 'File Sharing Salon cash 2 · Soren Costa Lumenloft · Lumenloft',
                'due_on' => '2026-12-04',
                'chase_on' => '2026-12-04',
                'currency_code' => 'Dublin Currency 2',
                'late_fee' => 3862.00,
                'money_note' => 'File Sharing Salon cash 2 · Soren Costa Lumenloft · Lumenloft is a salon and wellness row for Lumenloft in Dublin, Ireland. The amount on this row is 3862.00 EUR. It belongs on the Money · Lumenloft book and is not reused by another application.'
            ]
        );
        FileSharingSalonCash::query()->updateOrCreate(
            ['payer_name' => 'File Sharing Salon cash 3 · Petra Moreau Lumenloft · Lumenloft'],
            [
                'payer_name' => 'File Sharing Salon cash 3 · Petra Moreau Lumenloft · Lumenloft',
                'due_on' => '2026-12-05',
                'chase_on' => '2026-12-05',
                'currency_code' => 'Dublin Currency 3',
                'late_fee' => 3886.00,
                'money_note' => 'File Sharing Salon cash 3 · Petra Moreau Lumenloft · Lumenloft is a salon and wellness row for Lumenloft in Dublin, Ireland. The amount on this row is 3886.00 EUR. It belongs on the Money · Lumenloft book and is not reused by another application.'
            ]
        );
        FileSharingSalonCash::query()->updateOrCreate(
            ['payer_name' => 'File Sharing Salon cash 4 · Nolan Costa Lumenloft · Lumenloft'],
            [
                'payer_name' => 'File Sharing Salon cash 4 · Nolan Costa Lumenloft · Lumenloft',
                'due_on' => '2026-12-06',
                'chase_on' => '2026-12-06',
                'currency_code' => 'Dublin Currency 4',
                'late_fee' => 3910.00,
                'money_note' => 'File Sharing Salon cash 4 · Nolan Costa Lumenloft · Lumenloft is a salon and wellness row for Lumenloft in Dublin, Ireland. The amount on this row is 3910.00 EUR. It belongs on the Money · Lumenloft book and is not reused by another application.'
            ]
        );
        FileSharingSalonCrew::query()->updateOrCreate(
            ['role_title' => 'File Sharing Salon crew 1 · Elena Moreau Lumenloft · Lumenloft'],
            [
                'role_title' => 'File Sharing Salon crew 1 · Elena Moreau Lumenloft · Lumenloft',
                'phone_no' => 'Dublin Phone 1',
                'hours_week' => 76,
                'active_crew' => true,
                'station_name' => 'Elena Moreau Lumenloft',
                'badge_code' => 'Dublin Badge 1'
            ]
        );
        FileSharingSalonCrew::query()->updateOrCreate(
            ['role_title' => 'File Sharing Salon crew 2 · Jonas Costa Lumenloft · Lumenloft'],
            [
                'role_title' => 'File Sharing Salon crew 2 · Jonas Costa Lumenloft · Lumenloft',
                'phone_no' => 'Dublin Phone 2',
                'hours_week' => 81,
                'active_crew' => false,
                'station_name' => 'Jonas Costa Lumenloft',
                'badge_code' => 'Dublin Badge 2'
            ]
        );
        FileSharingSalonCrew::query()->updateOrCreate(
            ['role_title' => 'File Sharing Salon crew 3 · Ines Moreau Lumenloft · Lumenloft'],
            [
                'role_title' => 'File Sharing Salon crew 3 · Ines Moreau Lumenloft · Lumenloft',
                'phone_no' => 'Dublin Phone 3',
                'hours_week' => 86,
                'active_crew' => true,
                'station_name' => 'Ines Moreau Lumenloft',
                'badge_code' => 'Dublin Badge 3'
            ]
        );
        FileSharingSalonCrew::query()->updateOrCreate(
            ['role_title' => 'File Sharing Salon crew 4 · Hugo Costa Lumenloft · Lumenloft'],
            [
                'role_title' => 'File Sharing Salon crew 4 · Hugo Costa Lumenloft · Lumenloft',
                'phone_no' => 'Dublin Phone 4',
                'hours_week' => 91,
                'active_crew' => false,
                'station_name' => 'Hugo Costa Lumenloft',
                'badge_code' => 'Dublin Badge 4'
            ]
        );
        FileSharingSalonSupply::query()->updateOrCreate(
            ['item_name' => 'File Sharing Salon supply 1 · Greta Moreau Lumenloft · Lumenloft'],
            [
                'item_name' => 'File Sharing Salon supply 1 · Greta Moreau Lumenloft · Lumenloft',
                'last_cost' => 3860.00,
                'preferred' => true,
                'quality_ok' => true,
                'supply_note' => 'File Sharing Salon supply 1 · Greta Moreau Lumenloft · Lumenloft is a salon and wellness row for Lumenloft in Dublin, Ireland. The amount on this row is 3860.00 EUR. It belongs on the Suppliers · File Sharing Salon book and is not reused by another application.',
                'currency_code' => 'Dublin Currency 1'
            ]
        );
        FileSharingSalonSupply::query()->updateOrCreate(
            ['item_name' => 'File Sharing Salon supply 2 · Luca Costa Lumenloft · Lumenloft'],
            [
                'item_name' => 'File Sharing Salon supply 2 · Luca Costa Lumenloft · Lumenloft',
                'last_cost' => 3884.00,
                'preferred' => false,
                'quality_ok' => false,
                'supply_note' => 'File Sharing Salon supply 2 · Luca Costa Lumenloft · Lumenloft is a salon and wellness row for Lumenloft in Dublin, Ireland. The amount on this row is 3884.00 EUR. It belongs on the Suppliers · File Sharing Salon book and is not reused by another application.',
                'currency_code' => 'Dublin Currency 2'
            ]
        );
        FileSharingSalonSupply::query()->updateOrCreate(
            ['item_name' => 'File Sharing Salon supply 3 · Freya Moreau Lumenloft · Lumenloft'],
            [
                'item_name' => 'File Sharing Salon supply 3 · Freya Moreau Lumenloft · Lumenloft',
                'last_cost' => 3908.00,
                'preferred' => true,
                'quality_ok' => true,
                'supply_note' => 'File Sharing Salon supply 3 · Freya Moreau Lumenloft · Lumenloft is a salon and wellness row for Lumenloft in Dublin, Ireland. The amount on this row is 3908.00 EUR. It belongs on the Suppliers · File Sharing Salon book and is not reused by another application.',
                'currency_code' => 'Dublin Currency 3'
            ]
        );
        FileSharingSalonSupply::query()->updateOrCreate(
            ['item_name' => 'File Sharing Salon supply 4 · Mateo Costa Lumenloft · Lumenloft'],
            [
                'item_name' => 'File Sharing Salon supply 4 · Mateo Costa Lumenloft · Lumenloft',
                'last_cost' => 3932.00,
                'preferred' => false,
                'quality_ok' => false,
                'supply_note' => 'File Sharing Salon supply 4 · Mateo Costa Lumenloft · Lumenloft is a salon and wellness row for Lumenloft in Dublin, Ireland. The amount on this row is 3932.00 EUR. It belongs on the Suppliers · File Sharing Salon book and is not reused by another application.',
                'currency_code' => 'Dublin Currency 4'
            ]
        );
        FileSharingSalonDiary::query()->updateOrCreate(
            ['witness_name' => 'File Sharing Salon diary 1 · Clara Moreau Lumenloft · Lumenloft'],
            [
                'witness_name' => 'File Sharing Salon diary 1 · Clara Moreau Lumenloft · Lumenloft',
                'minutes_spent' => 76,
                'public_flag' => true,
                'happened_on' => '2026-12-03',
                'follow_up_on' => '2026-12-03',
                'closed_flag' => true
            ]
        );
        FileSharingSalonDiary::query()->updateOrCreate(
            ['witness_name' => 'File Sharing Salon diary 2 · Soren Costa Lumenloft · Lumenloft'],
            [
                'witness_name' => 'File Sharing Salon diary 2 · Soren Costa Lumenloft · Lumenloft',
                'minutes_spent' => 81,
                'public_flag' => false,
                'happened_on' => '2026-12-04',
                'follow_up_on' => '2026-12-04',
                'closed_flag' => false
            ]
        );
        FileSharingSalonDiary::query()->updateOrCreate(
            ['witness_name' => 'File Sharing Salon diary 3 · Petra Moreau Lumenloft · Lumenloft'],
            [
                'witness_name' => 'File Sharing Salon diary 3 · Petra Moreau Lumenloft · Lumenloft',
                'minutes_spent' => 86,
                'public_flag' => true,
                'happened_on' => '2026-12-05',
                'follow_up_on' => '2026-12-05',
                'closed_flag' => true
            ]
        );
        FileSharingSalonDiary::query()->updateOrCreate(
            ['witness_name' => 'File Sharing Salon diary 4 · Nolan Costa Lumenloft · Lumenloft'],
            [
                'witness_name' => 'File Sharing Salon diary 4 · Nolan Costa Lumenloft · Lumenloft',
                'minutes_spent' => 91,
                'public_flag' => false,
                'happened_on' => '2026-12-06',
                'follow_up_on' => '2026-12-06',
                'closed_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'file-sharing-salon-open'],
            [
                'title' => 'How Lumenloft opens File Sharing Salon',
                'excerpt' => 'Lumenloft in Dublin: For salon and wellness in Dublin, Lumenloft uses File Sharing Salon instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Lumenloft in Dublin runs File Sharing Salon from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'file-sharing-salon-monday'],
            [
                'title' => 'File Sharing Salon Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open File Sharing Salon, then Money · Lumenloft, then Diary · Lumenloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
