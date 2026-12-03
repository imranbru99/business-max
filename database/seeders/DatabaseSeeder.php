<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessMaxRecord;
use App\Models\BusinessMaxParty;
use App\Models\BusinessMaxCash;
use App\Models\BusinessMaxCrew;
use App\Models\BusinessMaxSupply;
use App\Models\BusinessMaxDiary;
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
                'name' => 'Quarrywest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97400000993',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-max.test'],
            [
                'name' => 'Omar Nasser Quarrywest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+974000009931',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-max.test'],
            [
                'name' => 'Layla Khan Quarrywest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+974000009932',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quarrywest',
            'legal_name' => 'Quarrywest Business Max',
            'tagline' => 'Business Max in Doha',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Qatar',
            'city' => 'Doha',
            'currency' => 'QAR',
            'address' => '1093 Corniche, Doha, Qatar',
            'timezone' => 'Asia/Qatar',
            'locale' => 'ar_QA',
            'company_phone' => '+97400000993',
            'company_email' => 'hello@business-max.test',
            'whatsapp' => '97400000993',
            'service_area' => 'Doha, Qatar',
            'tax_name' => 'VAT',
            'tax_rate' => '0',
            'invoice_prefix' => 'QUAR-0993',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessMaxRecord::query()->updateOrCreate(
            ['job_title' => 'Business Max record 1 · Omar Nasser Quarrywest · Quarrywest'],
            [
                'job_title' => 'Business Max record 1 · Omar Nasser Quarrywest · Quarrywest',
                'booked_for' => '2026-12-22 08:15:00',
                'due_on' => '2026-12-22',
                'channel_name' => 'Omar Nasser Quarrywest',
                'money_amount' => 4507.00,
                'tax_amount' => 4507.00
            ]
        );
        BusinessMaxRecord::query()->updateOrCreate(
            ['job_title' => 'Business Max record 2 · Layla Khan Quarrywest · Quarrywest'],
            [
                'job_title' => 'Business Max record 2 · Layla Khan Quarrywest · Quarrywest',
                'booked_for' => '2026-12-23 09:15:00',
                'due_on' => '2026-12-23',
                'channel_name' => 'Layla Khan Quarrywest',
                'money_amount' => 4531.00,
                'tax_amount' => 4531.00
            ]
        );
        BusinessMaxRecord::query()->updateOrCreate(
            ['job_title' => 'Business Max record 3 · Hassan Nasser Quarrywest · Quarrywest'],
            [
                'job_title' => 'Business Max record 3 · Hassan Nasser Quarrywest · Quarrywest',
                'booked_for' => '2026-12-24 10:15:00',
                'due_on' => '2026-12-24',
                'channel_name' => 'Hassan Nasser Quarrywest',
                'money_amount' => 4555.00,
                'tax_amount' => 4555.00
            ]
        );
        BusinessMaxRecord::query()->updateOrCreate(
            ['job_title' => 'Business Max record 4 · Yara Khan Quarrywest · Quarrywest'],
            [
                'job_title' => 'Business Max record 4 · Yara Khan Quarrywest · Quarrywest',
                'booked_for' => '2026-12-25 11:15:00',
                'due_on' => '2026-12-25',
                'channel_name' => 'Yara Khan Quarrywest',
                'money_amount' => 4579.00,
                'tax_amount' => 4579.00
            ]
        );
        BusinessMaxParty::query()->updateOrCreate(
            ['account_name' => 'Business Max party 1 · Karim Nasser Quarrywest · Quarrywest'],
            [
                'account_name' => 'Business Max party 1 · Karim Nasser Quarrywest · Quarrywest',
                'phone_no' => 'Doha Phone 1',
                'open_balance' => 4518.00,
                'since_on' => '2026-12-22',
                'account_note' => 'Business Max party 1 · Karim Nasser Quarrywest · Quarrywest is a local business row for Quarrywest in Doha, Qatar. The amount on this row is 4518.00 QAR. It belongs on the Accounts · Business Max book and is not reused by another application.',
                'reference_code' => 'Doha Reference 1'
            ]
        );
        BusinessMaxParty::query()->updateOrCreate(
            ['account_name' => 'Business Max party 2 · Hiba Khan Quarrywest · Quarrywest'],
            [
                'account_name' => 'Business Max party 2 · Hiba Khan Quarrywest · Quarrywest',
                'phone_no' => 'Doha Phone 2',
                'open_balance' => 4542.00,
                'since_on' => '2026-12-23',
                'account_note' => 'Business Max party 2 · Hiba Khan Quarrywest · Quarrywest is a local business row for Quarrywest in Doha, Qatar. The amount on this row is 4542.00 QAR. It belongs on the Accounts · Business Max book and is not reused by another application.',
                'reference_code' => 'Doha Reference 2'
            ]
        );
        BusinessMaxParty::query()->updateOrCreate(
            ['account_name' => 'Business Max party 3 · Samir Nasser Quarrywest · Quarrywest'],
            [
                'account_name' => 'Business Max party 3 · Samir Nasser Quarrywest · Quarrywest',
                'phone_no' => 'Doha Phone 3',
                'open_balance' => 4566.00,
                'since_on' => '2026-12-24',
                'account_note' => 'Business Max party 3 · Samir Nasser Quarrywest · Quarrywest is a local business row for Quarrywest in Doha, Qatar. The amount on this row is 4566.00 QAR. It belongs on the Accounts · Business Max book and is not reused by another application.',
                'reference_code' => 'Doha Reference 3'
            ]
        );
        BusinessMaxParty::query()->updateOrCreate(
            ['account_name' => 'Business Max party 4 · Dina Khan Quarrywest · Quarrywest'],
            [
                'account_name' => 'Business Max party 4 · Dina Khan Quarrywest · Quarrywest',
                'phone_no' => 'Doha Phone 4',
                'open_balance' => 4590.00,
                'since_on' => '2026-12-25',
                'account_note' => 'Business Max party 4 · Dina Khan Quarrywest · Quarrywest is a local business row for Quarrywest in Doha, Qatar. The amount on this row is 4590.00 QAR. It belongs on the Accounts · Business Max book and is not reused by another application.',
                'reference_code' => 'Doha Reference 4'
            ]
        );
        BusinessMaxCash::query()->updateOrCreate(
            ['money_title' => 'Business Max cash 1 · Rashid Nasser Quarrywest · Quarrywest'],
            [
                'money_title' => 'Business Max cash 1 · Rashid Nasser Quarrywest · Quarrywest',
                'issued_on' => '2026-12-22',
                'due_on' => '2026-12-22',
                'paid_amount' => 4529.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-22'
            ]
        );
        BusinessMaxCash::query()->updateOrCreate(
            ['money_title' => 'Business Max cash 2 · Salma Khan Quarrywest · Quarrywest'],
            [
                'money_title' => 'Business Max cash 2 · Salma Khan Quarrywest · Quarrywest',
                'issued_on' => '2026-12-23',
                'due_on' => '2026-12-23',
                'paid_amount' => 4553.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-23'
            ]
        );
        BusinessMaxCash::query()->updateOrCreate(
            ['money_title' => 'Business Max cash 3 · Farid Nasser Quarrywest · Quarrywest'],
            [
                'money_title' => 'Business Max cash 3 · Farid Nasser Quarrywest · Quarrywest',
                'issued_on' => '2026-12-24',
                'due_on' => '2026-12-24',
                'paid_amount' => 4577.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-24'
            ]
        );
        BusinessMaxCash::query()->updateOrCreate(
            ['money_title' => 'Business Max cash 4 · Amira Khan Quarrywest · Quarrywest'],
            [
                'money_title' => 'Business Max cash 4 · Amira Khan Quarrywest · Quarrywest',
                'issued_on' => '2026-12-25',
                'due_on' => '2026-12-25',
                'paid_amount' => 4601.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-25'
            ]
        );
        BusinessMaxCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Max crew 1 · Omar Nasser Quarrywest · Quarrywest'],
            [
                'crew_name' => 'Business Max crew 1 · Omar Nasser Quarrywest · Quarrywest',
                'shift_name' => 'open',
                'phone_no' => 'Doha Phone 1',
                'hired_on' => '2026-12-22',
                'station_name' => 'Omar Nasser Quarrywest',
                'badge_code' => 'Doha Badge 1'
            ]
        );
        BusinessMaxCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Max crew 2 · Layla Khan Quarrywest · Quarrywest'],
            [
                'crew_name' => 'Business Max crew 2 · Layla Khan Quarrywest · Quarrywest',
                'shift_name' => 'mid',
                'phone_no' => 'Doha Phone 2',
                'hired_on' => '2026-12-23',
                'station_name' => 'Layla Khan Quarrywest',
                'badge_code' => 'Doha Badge 2'
            ]
        );
        BusinessMaxCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Max crew 3 · Hassan Nasser Quarrywest · Quarrywest'],
            [
                'crew_name' => 'Business Max crew 3 · Hassan Nasser Quarrywest · Quarrywest',
                'shift_name' => 'close',
                'phone_no' => 'Doha Phone 3',
                'hired_on' => '2026-12-24',
                'station_name' => 'Hassan Nasser Quarrywest',
                'badge_code' => 'Doha Badge 3'
            ]
        );
        BusinessMaxCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Max crew 4 · Yara Khan Quarrywest · Quarrywest'],
            [
                'crew_name' => 'Business Max crew 4 · Yara Khan Quarrywest · Quarrywest',
                'shift_name' => 'night',
                'phone_no' => 'Doha Phone 4',
                'hired_on' => '2026-12-25',
                'station_name' => 'Yara Khan Quarrywest',
                'badge_code' => 'Doha Badge 4'
            ]
        );
        BusinessMaxSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Max supply 1 · Karim Nasser Quarrywest · Quarrywest'],
            [
                'supplier_name' => 'Business Max supply 1 · Karim Nasser Quarrywest · Quarrywest',
                'sku_code' => 'Doha Supplier SKU 1',
                'last_cost' => 4551.00,
                'contract_until' => '2026-12-22',
                'warehouse_name' => 'Karim Nasser Quarrywest',
                'currency_code' => 'Doha Currency 1'
            ]
        );
        BusinessMaxSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Max supply 2 · Hiba Khan Quarrywest · Quarrywest'],
            [
                'supplier_name' => 'Business Max supply 2 · Hiba Khan Quarrywest · Quarrywest',
                'sku_code' => 'Doha Supplier SKU 2',
                'last_cost' => 4575.00,
                'contract_until' => '2026-12-23',
                'warehouse_name' => 'Hiba Khan Quarrywest',
                'currency_code' => 'Doha Currency 2'
            ]
        );
        BusinessMaxSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Max supply 3 · Samir Nasser Quarrywest · Quarrywest'],
            [
                'supplier_name' => 'Business Max supply 3 · Samir Nasser Quarrywest · Quarrywest',
                'sku_code' => 'Doha Supplier SKU 3',
                'last_cost' => 4599.00,
                'contract_until' => '2026-12-24',
                'warehouse_name' => 'Samir Nasser Quarrywest',
                'currency_code' => 'Doha Currency 3'
            ]
        );
        BusinessMaxSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Max supply 4 · Dina Khan Quarrywest · Quarrywest'],
            [
                'supplier_name' => 'Business Max supply 4 · Dina Khan Quarrywest · Quarrywest',
                'sku_code' => 'Doha Supplier SKU 4',
                'last_cost' => 4623.00,
                'contract_until' => '2026-12-25',
                'warehouse_name' => 'Dina Khan Quarrywest',
                'currency_code' => 'Doha Currency 4'
            ]
        );
        BusinessMaxDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Max diary 1 · Rashid Nasser Quarrywest · Quarrywest'],
            [
                'entry_title' => 'Business Max diary 1 · Rashid Nasser Quarrywest · Quarrywest',
                'happened_at' => '2026-12-22 08:15:00',
                'follow_up_on' => '2026-12-22',
                'cost_impact' => 4562.00,
                'public_flag' => true,
                'diary_note' => 'Business Max diary 1 · Rashid Nasser Quarrywest · Quarrywest is a local business row for Quarrywest in Doha, Qatar. The amount on this row is 4562.00 QAR. It belongs on the Diary · Quarrywest book and is not reused by another application.'
            ]
        );
        BusinessMaxDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Max diary 2 · Salma Khan Quarrywest · Quarrywest'],
            [
                'entry_title' => 'Business Max diary 2 · Salma Khan Quarrywest · Quarrywest',
                'happened_at' => '2026-12-23 09:15:00',
                'follow_up_on' => '2026-12-23',
                'cost_impact' => 4586.00,
                'public_flag' => false,
                'diary_note' => 'Business Max diary 2 · Salma Khan Quarrywest · Quarrywest is a local business row for Quarrywest in Doha, Qatar. The amount on this row is 4586.00 QAR. It belongs on the Diary · Quarrywest book and is not reused by another application.'
            ]
        );
        BusinessMaxDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Max diary 3 · Farid Nasser Quarrywest · Quarrywest'],
            [
                'entry_title' => 'Business Max diary 3 · Farid Nasser Quarrywest · Quarrywest',
                'happened_at' => '2026-12-24 10:15:00',
                'follow_up_on' => '2026-12-24',
                'cost_impact' => 4610.00,
                'public_flag' => true,
                'diary_note' => 'Business Max diary 3 · Farid Nasser Quarrywest · Quarrywest is a local business row for Quarrywest in Doha, Qatar. The amount on this row is 4610.00 QAR. It belongs on the Diary · Quarrywest book and is not reused by another application.'
            ]
        );
        BusinessMaxDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Max diary 4 · Amira Khan Quarrywest · Quarrywest'],
            [
                'entry_title' => 'Business Max diary 4 · Amira Khan Quarrywest · Quarrywest',
                'happened_at' => '2026-12-25 11:15:00',
                'follow_up_on' => '2026-12-25',
                'cost_impact' => 4634.00,
                'public_flag' => false,
                'diary_note' => 'Business Max diary 4 · Amira Khan Quarrywest · Quarrywest is a local business row for Quarrywest in Doha, Qatar. The amount on this row is 4634.00 QAR. It belongs on the Diary · Quarrywest book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-max-open'],
            [
                'title' => 'How Quarrywest opens Business Max',
                'excerpt' => 'Business Max is the operating desk Quarrywest uses in Doha for local business work: customers, stock, money, and the people on the desk.',
                'body' => 'Quarrywest in Doha runs Business Max from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-max-monday'],
            [
                'title' => 'Business Max Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Max, then Money · Quarrywest, then Diary · Quarrywest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
