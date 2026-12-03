<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StaffPerformancePropertyRecord;
use App\Models\StaffPerformancePropertyParty;
use App\Models\StaffPerformancePropertyCash;
use App\Models\StaffPerformancePropertyCrew;
use App\Models\StaffPerformancePropertySupply;
use App\Models\StaffPerformancePropertyDiary;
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
                'name' => 'Beacontable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35300000428',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@staff-performance-property.test'],
            [
                'name' => 'Elena Lind Beacontable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+353000004281',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@staff-performance-property.test'],
            [
                'name' => 'Jonas Keller Beacontable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+353000004282',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Beacontable',
            'legal_name' => 'Beacontable Staff Performance Property',
            'tagline' => 'Staff Performance Property in Dublin',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ireland',
            'city' => 'Dublin',
            'currency' => 'EUR',
            'address' => '528 Grafton Street, Dublin, Ireland',
            'timezone' => 'Europe/Dublin',
            'locale' => 'en_IE',
            'company_phone' => '+35300000428',
            'company_email' => 'hello@staff-performance-property.test',
            'whatsapp' => '35300000428',
            'service_area' => 'Dublin, Ireland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'BEAC-0428',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                StaffPerformancePropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Staff Performance Property record 1 · Elena Lind Beacontable · Beacontable'],
            [
                'property_code' => 'Staff Performance Property record 1 · Elena Lind Beacontable · Beacontable',
                'address_line' => 'Dublin Address 1',
                'available_on' => '2026-12-24',
                'keys_ready' => true,
                'property_note' => 'Staff Performance Property record 1 · Elena Lind Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3372.00 EUR. It belongs on the Staff Performance Property book and is not reused by another application.',
                'reference_code' => 'Dublin Reference 1'
            ]
        );
        StaffPerformancePropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Staff Performance Property record 2 · Jonas Keller Beacontable · Beacontable'],
            [
                'property_code' => 'Staff Performance Property record 2 · Jonas Keller Beacontable · Beacontable',
                'address_line' => 'Dublin Address 2',
                'available_on' => '2026-12-25',
                'keys_ready' => false,
                'property_note' => 'Staff Performance Property record 2 · Jonas Keller Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3396.00 EUR. It belongs on the Staff Performance Property book and is not reused by another application.',
                'reference_code' => 'Dublin Reference 2'
            ]
        );
        StaffPerformancePropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Staff Performance Property record 3 · Ines Lind Beacontable · Beacontable'],
            [
                'property_code' => 'Staff Performance Property record 3 · Ines Lind Beacontable · Beacontable',
                'address_line' => 'Dublin Address 3',
                'available_on' => '2026-12-26',
                'keys_ready' => true,
                'property_note' => 'Staff Performance Property record 3 · Ines Lind Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3420.00 EUR. It belongs on the Staff Performance Property book and is not reused by another application.',
                'reference_code' => 'Dublin Reference 3'
            ]
        );
        StaffPerformancePropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Staff Performance Property record 4 · Hugo Keller Beacontable · Beacontable'],
            [
                'property_code' => 'Staff Performance Property record 4 · Hugo Keller Beacontable · Beacontable',
                'address_line' => 'Dublin Address 4',
                'available_on' => '2026-12-27',
                'keys_ready' => false,
                'property_note' => 'Staff Performance Property record 4 · Hugo Keller Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3444.00 EUR. It belongs on the Staff Performance Property book and is not reused by another application.',
                'reference_code' => 'Dublin Reference 4'
            ]
        );
        StaffPerformancePropertyParty::query()->updateOrCreate(
            ['account_name' => 'Staff Performance Property party 1 · Greta Lind Beacontable · Beacontable'],
            [
                'account_name' => 'Staff Performance Property party 1 · Greta Lind Beacontable · Beacontable',
                'contact_name' => 'Greta Lind Beacontable',
                'since_on' => '2026-12-24',
                'quantity_count' => 70,
                'tax_amount' => 3383.00,
                'condition_note' => 'Staff Performance Property party 1 · Greta Lind Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3383.00 EUR. It belongs on the Accounts · Staff Performance Property book and is not reused by another application.'
            ]
        );
        StaffPerformancePropertyParty::query()->updateOrCreate(
            ['account_name' => 'Staff Performance Property party 2 · Luca Keller Beacontable · Beacontable'],
            [
                'account_name' => 'Staff Performance Property party 2 · Luca Keller Beacontable · Beacontable',
                'contact_name' => 'Luca Keller Beacontable',
                'since_on' => '2026-12-25',
                'quantity_count' => 75,
                'tax_amount' => 3407.00,
                'condition_note' => 'Staff Performance Property party 2 · Luca Keller Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3407.00 EUR. It belongs on the Accounts · Staff Performance Property book and is not reused by another application.'
            ]
        );
        StaffPerformancePropertyParty::query()->updateOrCreate(
            ['account_name' => 'Staff Performance Property party 3 · Freya Lind Beacontable · Beacontable'],
            [
                'account_name' => 'Staff Performance Property party 3 · Freya Lind Beacontable · Beacontable',
                'contact_name' => 'Freya Lind Beacontable',
                'since_on' => '2026-12-26',
                'quantity_count' => 80,
                'tax_amount' => 3431.00,
                'condition_note' => 'Staff Performance Property party 3 · Freya Lind Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3431.00 EUR. It belongs on the Accounts · Staff Performance Property book and is not reused by another application.'
            ]
        );
        StaffPerformancePropertyParty::query()->updateOrCreate(
            ['account_name' => 'Staff Performance Property party 4 · Mateo Keller Beacontable · Beacontable'],
            [
                'account_name' => 'Staff Performance Property party 4 · Mateo Keller Beacontable · Beacontable',
                'contact_name' => 'Mateo Keller Beacontable',
                'since_on' => '2026-12-27',
                'quantity_count' => 85,
                'tax_amount' => 3455.00,
                'condition_note' => 'Staff Performance Property party 4 · Mateo Keller Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3455.00 EUR. It belongs on the Accounts · Staff Performance Property book and is not reused by another application.'
            ]
        );
        StaffPerformancePropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Performance Property cash 1 · Clara Lind Beacontable · Beacontable'],
            [
                'currency_code' => 'Staff Performance Property cash 1 · Clara Lind Beacontable · Beacontable',
                'late_fee' => 3394.00,
                'money_note' => 'Staff Performance Property cash 1 · Clara Lind Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3394.00 EUR. It belongs on the Money · Beacontable book and is not reused by another application.',
                'net_amount' => 3394.00,
                'money_state' => 'draft',
                'receipt_sent' => true
            ]
        );
        StaffPerformancePropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Performance Property cash 2 · Soren Keller Beacontable · Beacontable'],
            [
                'currency_code' => 'Staff Performance Property cash 2 · Soren Keller Beacontable · Beacontable',
                'late_fee' => 3418.00,
                'money_note' => 'Staff Performance Property cash 2 · Soren Keller Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3418.00 EUR. It belongs on the Money · Beacontable book and is not reused by another application.',
                'net_amount' => 3418.00,
                'money_state' => 'sent',
                'receipt_sent' => false
            ]
        );
        StaffPerformancePropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Performance Property cash 3 · Petra Lind Beacontable · Beacontable'],
            [
                'currency_code' => 'Staff Performance Property cash 3 · Petra Lind Beacontable · Beacontable',
                'late_fee' => 3442.00,
                'money_note' => 'Staff Performance Property cash 3 · Petra Lind Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3442.00 EUR. It belongs on the Money · Beacontable book and is not reused by another application.',
                'net_amount' => 3442.00,
                'money_state' => 'partial',
                'receipt_sent' => true
            ]
        );
        StaffPerformancePropertyCash::query()->updateOrCreate(
            ['currency_code' => 'Staff Performance Property cash 4 · Nolan Keller Beacontable · Beacontable'],
            [
                'currency_code' => 'Staff Performance Property cash 4 · Nolan Keller Beacontable · Beacontable',
                'late_fee' => 3466.00,
                'money_note' => 'Staff Performance Property cash 4 · Nolan Keller Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3466.00 EUR. It belongs on the Money · Beacontable book and is not reused by another application.',
                'net_amount' => 3466.00,
                'money_state' => 'paid',
                'receipt_sent' => false
            ]
        );
        StaffPerformancePropertyCrew::query()->updateOrCreate(
            ['skill_name' => 'Staff Performance Property crew 1 · Elena Lind Beacontable · Beacontable'],
            [
                'skill_name' => 'Staff Performance Property crew 1 · Elena Lind Beacontable · Beacontable',
                'overtime_ok' => true,
                'emergency_name' => 'Elena Lind Beacontable',
                'language_name' => 'Elena Lind Beacontable',
                'hired_on' => '2026-12-24',
                'hours_week' => 70
            ]
        );
        StaffPerformancePropertyCrew::query()->updateOrCreate(
            ['skill_name' => 'Staff Performance Property crew 2 · Jonas Keller Beacontable · Beacontable'],
            [
                'skill_name' => 'Staff Performance Property crew 2 · Jonas Keller Beacontable · Beacontable',
                'overtime_ok' => false,
                'emergency_name' => 'Jonas Keller Beacontable',
                'language_name' => 'Jonas Keller Beacontable',
                'hired_on' => '2026-12-25',
                'hours_week' => 75
            ]
        );
        StaffPerformancePropertyCrew::query()->updateOrCreate(
            ['skill_name' => 'Staff Performance Property crew 3 · Ines Lind Beacontable · Beacontable'],
            [
                'skill_name' => 'Staff Performance Property crew 3 · Ines Lind Beacontable · Beacontable',
                'overtime_ok' => true,
                'emergency_name' => 'Ines Lind Beacontable',
                'language_name' => 'Ines Lind Beacontable',
                'hired_on' => '2026-12-26',
                'hours_week' => 80
            ]
        );
        StaffPerformancePropertyCrew::query()->updateOrCreate(
            ['skill_name' => 'Staff Performance Property crew 4 · Hugo Keller Beacontable · Beacontable'],
            [
                'skill_name' => 'Staff Performance Property crew 4 · Hugo Keller Beacontable · Beacontable',
                'overtime_ok' => false,
                'emergency_name' => 'Hugo Keller Beacontable',
                'language_name' => 'Hugo Keller Beacontable',
                'hired_on' => '2026-12-27',
                'hours_week' => 85
            ]
        );
        StaffPerformancePropertySupply::query()->updateOrCreate(
            ['warehouse_name' => 'Staff Performance Property supply 1 · Greta Lind Beacontable · Beacontable'],
            [
                'warehouse_name' => 'Staff Performance Property supply 1 · Greta Lind Beacontable · Beacontable',
                'supply_note' => 'Staff Performance Property supply 1 · Greta Lind Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3416.00 EUR. It belongs on the Suppliers · Staff Performance Property book and is not reused by another application.',
                'tax_number' => 'Dublin Tax number 1',
                'lead_days' => 70,
                'min_order' => 70,
                'contract_until' => '2026-12-24'
            ]
        );
        StaffPerformancePropertySupply::query()->updateOrCreate(
            ['warehouse_name' => 'Staff Performance Property supply 2 · Luca Keller Beacontable · Beacontable'],
            [
                'warehouse_name' => 'Staff Performance Property supply 2 · Luca Keller Beacontable · Beacontable',
                'supply_note' => 'Staff Performance Property supply 2 · Luca Keller Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3440.00 EUR. It belongs on the Suppliers · Staff Performance Property book and is not reused by another application.',
                'tax_number' => 'Dublin Tax number 2',
                'lead_days' => 75,
                'min_order' => 75,
                'contract_until' => '2026-12-25'
            ]
        );
        StaffPerformancePropertySupply::query()->updateOrCreate(
            ['warehouse_name' => 'Staff Performance Property supply 3 · Freya Lind Beacontable · Beacontable'],
            [
                'warehouse_name' => 'Staff Performance Property supply 3 · Freya Lind Beacontable · Beacontable',
                'supply_note' => 'Staff Performance Property supply 3 · Freya Lind Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3464.00 EUR. It belongs on the Suppliers · Staff Performance Property book and is not reused by another application.',
                'tax_number' => 'Dublin Tax number 3',
                'lead_days' => 80,
                'min_order' => 80,
                'contract_until' => '2026-12-26'
            ]
        );
        StaffPerformancePropertySupply::query()->updateOrCreate(
            ['warehouse_name' => 'Staff Performance Property supply 4 · Mateo Keller Beacontable · Beacontable'],
            [
                'warehouse_name' => 'Staff Performance Property supply 4 · Mateo Keller Beacontable · Beacontable',
                'supply_note' => 'Staff Performance Property supply 4 · Mateo Keller Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3488.00 EUR. It belongs on the Suppliers · Staff Performance Property book and is not reused by another application.',
                'tax_number' => 'Dublin Tax number 4',
                'lead_days' => 85,
                'min_order' => 85,
                'contract_until' => '2026-12-27'
            ]
        );
        StaffPerformancePropertyDiary::query()->updateOrCreate(
            ['witness_name' => 'Staff Performance Property diary 1 · Clara Lind Beacontable · Beacontable'],
            [
                'witness_name' => 'Staff Performance Property diary 1 · Clara Lind Beacontable · Beacontable',
                'minutes_spent' => 70,
                'cost_impact' => 3427.00,
                'public_flag' => true,
                'diary_note' => 'Staff Performance Property diary 1 · Clara Lind Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3427.00 EUR. It belongs on the Diary · Beacontable book and is not reused by another application.',
                'closed_flag' => true
            ]
        );
        StaffPerformancePropertyDiary::query()->updateOrCreate(
            ['witness_name' => 'Staff Performance Property diary 2 · Soren Keller Beacontable · Beacontable'],
            [
                'witness_name' => 'Staff Performance Property diary 2 · Soren Keller Beacontable · Beacontable',
                'minutes_spent' => 75,
                'cost_impact' => 3451.00,
                'public_flag' => false,
                'diary_note' => 'Staff Performance Property diary 2 · Soren Keller Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3451.00 EUR. It belongs on the Diary · Beacontable book and is not reused by another application.',
                'closed_flag' => false
            ]
        );
        StaffPerformancePropertyDiary::query()->updateOrCreate(
            ['witness_name' => 'Staff Performance Property diary 3 · Petra Lind Beacontable · Beacontable'],
            [
                'witness_name' => 'Staff Performance Property diary 3 · Petra Lind Beacontable · Beacontable',
                'minutes_spent' => 80,
                'cost_impact' => 3475.00,
                'public_flag' => true,
                'diary_note' => 'Staff Performance Property diary 3 · Petra Lind Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3475.00 EUR. It belongs on the Diary · Beacontable book and is not reused by another application.',
                'closed_flag' => true
            ]
        );
        StaffPerformancePropertyDiary::query()->updateOrCreate(
            ['witness_name' => 'Staff Performance Property diary 4 · Nolan Keller Beacontable · Beacontable'],
            [
                'witness_name' => 'Staff Performance Property diary 4 · Nolan Keller Beacontable · Beacontable',
                'minutes_spent' => 85,
                'cost_impact' => 3499.00,
                'public_flag' => false,
                'diary_note' => 'Staff Performance Property diary 4 · Nolan Keller Beacontable · Beacontable is a real estate row for Beacontable in Dublin, Ireland. The amount on this row is 3499.00 EUR. It belongs on the Diary · Beacontable book and is not reused by another application.',
                'closed_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'staff-performance-property-open'],
            [
                'title' => 'How Beacontable opens Staff Performance Property',
                'excerpt' => 'Staff Performance Property at Beacontable is how a Dublin portfolio opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Beacontable in Dublin runs Staff Performance Property from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'staff-performance-property-monday'],
            [
                'title' => 'Staff Performance Property Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Staff Performance Property, then Money · Beacontable, then Diary · Beacontable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
