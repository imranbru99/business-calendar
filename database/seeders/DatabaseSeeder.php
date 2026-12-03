<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessCalendarRecord;
use App\Models\BusinessCalendarParty;
use App\Models\BusinessCalendarCash;
use App\Models\BusinessCalendarCrew;
use App\Models\BusinessCalendarSupply;
use App\Models\BusinessCalendarDiary;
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
                'name' => 'Lanternpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35100000938',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-calendar.test'],
            [
                'name' => 'Elena Lind Lanternpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+351000009381',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-calendar.test'],
            [
                'name' => 'Jonas Keller Lanternpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+351000009382',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lanternpoint',
            'legal_name' => 'Lanternpoint Business Calendar',
            'tagline' => 'Business Calendar in Lisbon',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Portugal',
            'city' => 'Lisbon',
            'currency' => 'EUR',
            'address' => '1038 Avenida da Liberdade, Lisbon, Portugal',
            'timezone' => 'Europe/Lisbon',
            'locale' => 'pt_PT',
            'company_phone' => '+35100000938',
            'company_email' => 'hello@business-calendar.test',
            'whatsapp' => '35100000938',
            'service_area' => 'Lisbon, Portugal',
            'tax_name' => 'IVA',
            'tax_rate' => '23',
            'invoice_prefix' => 'LANT-0938',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessCalendarRecord::query()->updateOrCreate(
            ['job_title' => 'Business Calendar record 1 · Elena Lind Lanternpoint · Lanternpoint'],
            [
                'job_title' => 'Business Calendar record 1 · Elena Lind Lanternpoint · Lanternpoint',
                'booked_for' => '2026-12-21 08:15:00',
                'charge_amt' => 3462.00,
                'balance_due' => 3462.00,
                'approved_flag' => true,
                'source_name' => 'Elena Lind Lanternpoint'
            ]
        );
        BusinessCalendarRecord::query()->updateOrCreate(
            ['job_title' => 'Business Calendar record 2 · Jonas Keller Lanternpoint · Lanternpoint'],
            [
                'job_title' => 'Business Calendar record 2 · Jonas Keller Lanternpoint · Lanternpoint',
                'booked_for' => '2026-12-22 09:15:00',
                'charge_amt' => 3486.00,
                'balance_due' => 3486.00,
                'approved_flag' => false,
                'source_name' => 'Jonas Keller Lanternpoint'
            ]
        );
        BusinessCalendarRecord::query()->updateOrCreate(
            ['job_title' => 'Business Calendar record 3 · Ines Lind Lanternpoint · Lanternpoint'],
            [
                'job_title' => 'Business Calendar record 3 · Ines Lind Lanternpoint · Lanternpoint',
                'booked_for' => '2026-12-23 10:15:00',
                'charge_amt' => 3510.00,
                'balance_due' => 3510.00,
                'approved_flag' => true,
                'source_name' => 'Ines Lind Lanternpoint'
            ]
        );
        BusinessCalendarRecord::query()->updateOrCreate(
            ['job_title' => 'Business Calendar record 4 · Hugo Keller Lanternpoint · Lanternpoint'],
            [
                'job_title' => 'Business Calendar record 4 · Hugo Keller Lanternpoint · Lanternpoint',
                'booked_for' => '2026-12-24 11:15:00',
                'charge_amt' => 3534.00,
                'balance_due' => 3534.00,
                'approved_flag' => false,
                'source_name' => 'Hugo Keller Lanternpoint'
            ]
        );
        BusinessCalendarParty::query()->updateOrCreate(
            ['account_name' => 'Business Calendar party 1 · Greta Lind Lanternpoint · Lanternpoint'],
            [
                'account_name' => 'Business Calendar party 1 · Greta Lind Lanternpoint · Lanternpoint',
                'phone_no' => 'Lisbon Phone 1',
                'city_name' => 'Greta Lind Lanternpoint',
                'owner_name' => 'Greta Lind Lanternpoint',
                'channel_name' => 'Greta Lind Lanternpoint',
                'balance_due' => 3473.00
            ]
        );
        BusinessCalendarParty::query()->updateOrCreate(
            ['account_name' => 'Business Calendar party 2 · Luca Keller Lanternpoint · Lanternpoint'],
            [
                'account_name' => 'Business Calendar party 2 · Luca Keller Lanternpoint · Lanternpoint',
                'phone_no' => 'Lisbon Phone 2',
                'city_name' => 'Luca Keller Lanternpoint',
                'owner_name' => 'Luca Keller Lanternpoint',
                'channel_name' => 'Luca Keller Lanternpoint',
                'balance_due' => 3497.00
            ]
        );
        BusinessCalendarParty::query()->updateOrCreate(
            ['account_name' => 'Business Calendar party 3 · Freya Lind Lanternpoint · Lanternpoint'],
            [
                'account_name' => 'Business Calendar party 3 · Freya Lind Lanternpoint · Lanternpoint',
                'phone_no' => 'Lisbon Phone 3',
                'city_name' => 'Freya Lind Lanternpoint',
                'owner_name' => 'Freya Lind Lanternpoint',
                'channel_name' => 'Freya Lind Lanternpoint',
                'balance_due' => 3521.00
            ]
        );
        BusinessCalendarParty::query()->updateOrCreate(
            ['account_name' => 'Business Calendar party 4 · Mateo Keller Lanternpoint · Lanternpoint'],
            [
                'account_name' => 'Business Calendar party 4 · Mateo Keller Lanternpoint · Lanternpoint',
                'phone_no' => 'Lisbon Phone 4',
                'city_name' => 'Mateo Keller Lanternpoint',
                'owner_name' => 'Mateo Keller Lanternpoint',
                'channel_name' => 'Mateo Keller Lanternpoint',
                'balance_due' => 3545.00
            ]
        );
        BusinessCalendarCash::query()->updateOrCreate(
            ['money_title' => 'Business Calendar cash 1 · Clara Lind Lanternpoint · Lanternpoint'],
            [
                'money_title' => 'Business Calendar cash 1 · Clara Lind Lanternpoint · Lanternpoint',
                'payer_name' => 'Clara Lind Lanternpoint',
                'issued_on' => '2026-12-21',
                'paid_amount' => 3484.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-21'
            ]
        );
        BusinessCalendarCash::query()->updateOrCreate(
            ['money_title' => 'Business Calendar cash 2 · Soren Keller Lanternpoint · Lanternpoint'],
            [
                'money_title' => 'Business Calendar cash 2 · Soren Keller Lanternpoint · Lanternpoint',
                'payer_name' => 'Soren Keller Lanternpoint',
                'issued_on' => '2026-12-22',
                'paid_amount' => 3508.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-22'
            ]
        );
        BusinessCalendarCash::query()->updateOrCreate(
            ['money_title' => 'Business Calendar cash 3 · Petra Lind Lanternpoint · Lanternpoint'],
            [
                'money_title' => 'Business Calendar cash 3 · Petra Lind Lanternpoint · Lanternpoint',
                'payer_name' => 'Petra Lind Lanternpoint',
                'issued_on' => '2026-12-23',
                'paid_amount' => 3532.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-23'
            ]
        );
        BusinessCalendarCash::query()->updateOrCreate(
            ['money_title' => 'Business Calendar cash 4 · Nolan Keller Lanternpoint · Lanternpoint'],
            [
                'money_title' => 'Business Calendar cash 4 · Nolan Keller Lanternpoint · Lanternpoint',
                'payer_name' => 'Nolan Keller Lanternpoint',
                'issued_on' => '2026-12-24',
                'paid_amount' => 3556.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-24'
            ]
        );
        BusinessCalendarCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Calendar crew 1 · Elena Lind Lanternpoint · Lanternpoint'],
            [
                'crew_name' => 'Business Calendar crew 1 · Elena Lind Lanternpoint · Lanternpoint',
                'role_title' => 'Lisbon Role title 1',
                'hourly_rate' => 3495.00,
                'phone_no' => 'Lisbon Phone 1',
                'active_crew' => true,
                'skill_name' => 'Elena Lind Lanternpoint'
            ]
        );
        BusinessCalendarCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Calendar crew 2 · Jonas Keller Lanternpoint · Lanternpoint'],
            [
                'crew_name' => 'Business Calendar crew 2 · Jonas Keller Lanternpoint · Lanternpoint',
                'role_title' => 'Lisbon Role title 2',
                'hourly_rate' => 3519.00,
                'phone_no' => 'Lisbon Phone 2',
                'active_crew' => false,
                'skill_name' => 'Jonas Keller Lanternpoint'
            ]
        );
        BusinessCalendarCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Calendar crew 3 · Ines Lind Lanternpoint · Lanternpoint'],
            [
                'crew_name' => 'Business Calendar crew 3 · Ines Lind Lanternpoint · Lanternpoint',
                'role_title' => 'Lisbon Role title 3',
                'hourly_rate' => 3543.00,
                'phone_no' => 'Lisbon Phone 3',
                'active_crew' => true,
                'skill_name' => 'Ines Lind Lanternpoint'
            ]
        );
        BusinessCalendarCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Calendar crew 4 · Hugo Keller Lanternpoint · Lanternpoint'],
            [
                'crew_name' => 'Business Calendar crew 4 · Hugo Keller Lanternpoint · Lanternpoint',
                'role_title' => 'Lisbon Role title 4',
                'hourly_rate' => 3567.00,
                'phone_no' => 'Lisbon Phone 4',
                'active_crew' => false,
                'skill_name' => 'Hugo Keller Lanternpoint'
            ]
        );
        BusinessCalendarSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Calendar supply 1 · Greta Lind Lanternpoint · Lanternpoint'],
            [
                'supplier_name' => 'Business Calendar supply 1 · Greta Lind Lanternpoint · Lanternpoint',
                'item_name' => 'Greta Lind Lanternpoint',
                'pack_qty' => 40,
                'preferred' => true,
                'contract_until' => '2026-12-21',
                'supply_note' => 'Business Calendar supply 1 · Greta Lind Lanternpoint · Lanternpoint is a local business row for Lanternpoint in Lisbon, Portugal. The amount on this row is 3506.00 EUR. It belongs on the Suppliers · Business Calendar book and is not reused by another application.'
            ]
        );
        BusinessCalendarSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Calendar supply 2 · Luca Keller Lanternpoint · Lanternpoint'],
            [
                'supplier_name' => 'Business Calendar supply 2 · Luca Keller Lanternpoint · Lanternpoint',
                'item_name' => 'Luca Keller Lanternpoint',
                'pack_qty' => 45,
                'preferred' => false,
                'contract_until' => '2026-12-22',
                'supply_note' => 'Business Calendar supply 2 · Luca Keller Lanternpoint · Lanternpoint is a local business row for Lanternpoint in Lisbon, Portugal. The amount on this row is 3530.00 EUR. It belongs on the Suppliers · Business Calendar book and is not reused by another application.'
            ]
        );
        BusinessCalendarSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Calendar supply 3 · Freya Lind Lanternpoint · Lanternpoint'],
            [
                'supplier_name' => 'Business Calendar supply 3 · Freya Lind Lanternpoint · Lanternpoint',
                'item_name' => 'Freya Lind Lanternpoint',
                'pack_qty' => 50,
                'preferred' => true,
                'contract_until' => '2026-12-23',
                'supply_note' => 'Business Calendar supply 3 · Freya Lind Lanternpoint · Lanternpoint is a local business row for Lanternpoint in Lisbon, Portugal. The amount on this row is 3554.00 EUR. It belongs on the Suppliers · Business Calendar book and is not reused by another application.'
            ]
        );
        BusinessCalendarSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Calendar supply 4 · Mateo Keller Lanternpoint · Lanternpoint'],
            [
                'supplier_name' => 'Business Calendar supply 4 · Mateo Keller Lanternpoint · Lanternpoint',
                'item_name' => 'Mateo Keller Lanternpoint',
                'pack_qty' => 55,
                'preferred' => false,
                'contract_until' => '2026-12-24',
                'supply_note' => 'Business Calendar supply 4 · Mateo Keller Lanternpoint · Lanternpoint is a local business row for Lanternpoint in Lisbon, Portugal. The amount on this row is 3578.00 EUR. It belongs on the Suppliers · Business Calendar book and is not reused by another application.'
            ]
        );
        BusinessCalendarDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Calendar diary 1 · Clara Lind Lanternpoint · Lanternpoint'],
            [
                'entry_title' => 'Business Calendar diary 1 · Clara Lind Lanternpoint · Lanternpoint',
                'happened_on' => '2026-12-21',
                'location_name' => 'Clara Lind Lanternpoint',
                'closed_flag' => true,
                'witness_name' => 'Clara Lind Lanternpoint',
                'cost_impact' => 3517.00
            ]
        );
        BusinessCalendarDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Calendar diary 2 · Soren Keller Lanternpoint · Lanternpoint'],
            [
                'entry_title' => 'Business Calendar diary 2 · Soren Keller Lanternpoint · Lanternpoint',
                'happened_on' => '2026-12-22',
                'location_name' => 'Soren Keller Lanternpoint',
                'closed_flag' => false,
                'witness_name' => 'Soren Keller Lanternpoint',
                'cost_impact' => 3541.00
            ]
        );
        BusinessCalendarDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Calendar diary 3 · Petra Lind Lanternpoint · Lanternpoint'],
            [
                'entry_title' => 'Business Calendar diary 3 · Petra Lind Lanternpoint · Lanternpoint',
                'happened_on' => '2026-12-23',
                'location_name' => 'Petra Lind Lanternpoint',
                'closed_flag' => true,
                'witness_name' => 'Petra Lind Lanternpoint',
                'cost_impact' => 3565.00
            ]
        );
        BusinessCalendarDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Calendar diary 4 · Nolan Keller Lanternpoint · Lanternpoint'],
            [
                'entry_title' => 'Business Calendar diary 4 · Nolan Keller Lanternpoint · Lanternpoint',
                'happened_on' => '2026-12-24',
                'location_name' => 'Nolan Keller Lanternpoint',
                'closed_flag' => false,
                'witness_name' => 'Nolan Keller Lanternpoint',
                'cost_impact' => 3589.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-calendar-open'],
            [
                'title' => 'How Lanternpoint opens Business Calendar',
                'excerpt' => 'In Lisbon, Lanternpoint runs Business Calendar as the daily book of the desk, from the first quote to the paid invoice.',
                'body' => 'Lanternpoint in Lisbon runs Business Calendar from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-calendar-monday'],
            [
                'title' => 'Business Calendar Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Calendar, then Money · Lanternpoint, then Diary · Lanternpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
