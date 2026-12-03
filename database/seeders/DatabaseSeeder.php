<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AppointmentLawyerRecord;
use App\Models\AppointmentLawyerParty;
use App\Models\AppointmentLawyerCash;
use App\Models\AppointmentLawyerCrew;
use App\Models\AppointmentLawyerSupply;
use App\Models\AppointmentLawyerDiary;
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
                'name' => 'Lumengate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+100000604',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@appointment-lawyer.test'],
            [
                'name' => 'Mateo Santos Lumengate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+1000006041',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@appointment-lawyer.test'],
            [
                'name' => 'Sofia Oliveira Lumengate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+1000006042',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumengate',
            'legal_name' => 'Lumengate Appointment Lawyer',
            'tagline' => 'Appointment Lawyer in Austin',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United States',
            'city' => 'Austin',
            'currency' => 'USD',
            'address' => '704 Congress Avenue, Austin, United States',
            'timezone' => 'America/Chicago',
            'locale' => 'en_US',
            'company_phone' => '+100000604',
            'company_email' => 'hello@appointment-lawyer.test',
            'whatsapp' => '100000604',
            'service_area' => 'Austin, United States',
            'tax_name' => 'Sales tax',
            'tax_rate' => '8.25',
            'invoice_prefix' => 'LUME-0604',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AppointmentLawyerRecord::query()->updateOrCreate(
            ['visit_title' => 'Appointment Lawyer record 1 · Mateo Santos Lumengate · Lumengate'],
            [
                'visit_title' => 'Appointment Lawyer record 1 · Mateo Santos Lumengate · Lumengate',
                'booked_for' => '2026-12-11 08:15:00',
                'visit_fee' => 1916.00,
                'opened_on' => '2026-12-11',
                'billable' => true,
                'priority_band' => 'low'
            ]
        );
        AppointmentLawyerRecord::query()->updateOrCreate(
            ['visit_title' => 'Appointment Lawyer record 2 · Sofia Oliveira Lumengate · Lumengate'],
            [
                'visit_title' => 'Appointment Lawyer record 2 · Sofia Oliveira Lumengate · Lumengate',
                'booked_for' => '2026-12-12 09:15:00',
                'visit_fee' => 1940.00,
                'opened_on' => '2026-12-12',
                'billable' => false,
                'priority_band' => 'normal'
            ]
        );
        AppointmentLawyerRecord::query()->updateOrCreate(
            ['visit_title' => 'Appointment Lawyer record 3 · Camila Santos Lumengate · Lumengate'],
            [
                'visit_title' => 'Appointment Lawyer record 3 · Camila Santos Lumengate · Lumengate',
                'booked_for' => '2026-12-13 10:15:00',
                'visit_fee' => 1964.00,
                'opened_on' => '2026-12-13',
                'billable' => true,
                'priority_band' => 'high'
            ]
        );
        AppointmentLawyerRecord::query()->updateOrCreate(
            ['visit_title' => 'Appointment Lawyer record 4 · Andre Oliveira Lumengate · Lumengate'],
            [
                'visit_title' => 'Appointment Lawyer record 4 · Andre Oliveira Lumengate · Lumengate',
                'booked_for' => '2026-12-14 11:15:00',
                'visit_fee' => 1988.00,
                'opened_on' => '2026-12-14',
                'billable' => false,
                'priority_band' => 'urgent'
            ]
        );
        AppointmentLawyerParty::query()->updateOrCreate(
            ['account_name' => 'Appointment Lawyer party 1 · Lucia Santos Lumengate · Lumengate'],
            [
                'account_name' => 'Appointment Lawyer party 1 · Lucia Santos Lumengate · Lumengate',
                'contact_name' => 'Lucia Santos Lumengate',
                'reference_code' => 'Austin Reference 1',
                'opened_on' => '2026-12-11',
                'approved_flag' => true,
                'source_name' => 'Lucia Santos Lumengate'
            ]
        );
        AppointmentLawyerParty::query()->updateOrCreate(
            ['account_name' => 'Appointment Lawyer party 2 · Diego Oliveira Lumengate · Lumengate'],
            [
                'account_name' => 'Appointment Lawyer party 2 · Diego Oliveira Lumengate · Lumengate',
                'contact_name' => 'Diego Oliveira Lumengate',
                'reference_code' => 'Austin Reference 2',
                'opened_on' => '2026-12-12',
                'approved_flag' => false,
                'source_name' => 'Diego Oliveira Lumengate'
            ]
        );
        AppointmentLawyerParty::query()->updateOrCreate(
            ['account_name' => 'Appointment Lawyer party 3 · Valentina Santos Lumengate · Lumengate'],
            [
                'account_name' => 'Appointment Lawyer party 3 · Valentina Santos Lumengate · Lumengate',
                'contact_name' => 'Valentina Santos Lumengate',
                'reference_code' => 'Austin Reference 3',
                'opened_on' => '2026-12-13',
                'approved_flag' => true,
                'source_name' => 'Valentina Santos Lumengate'
            ]
        );
        AppointmentLawyerParty::query()->updateOrCreate(
            ['account_name' => 'Appointment Lawyer party 4 · Noah Oliveira Lumengate · Lumengate'],
            [
                'account_name' => 'Appointment Lawyer party 4 · Noah Oliveira Lumengate · Lumengate',
                'contact_name' => 'Noah Oliveira Lumengate',
                'reference_code' => 'Austin Reference 4',
                'opened_on' => '2026-12-14',
                'approved_flag' => false,
                'source_name' => 'Noah Oliveira Lumengate'
            ]
        );
        AppointmentLawyerCash::query()->updateOrCreate(
            ['money_title' => 'Appointment Lawyer cash 1 · Isabella Santos Lumengate · Lumengate'],
            [
                'money_title' => 'Appointment Lawyer cash 1 · Isabella Santos Lumengate · Lumengate',
                'net_amount' => 1938.00,
                'money_state' => 'draft',
                'late_fee' => 1938.00,
                'approved_flag' => true,
                'money_note' => 'Appointment Lawyer cash 1 · Isabella Santos Lumengate · Lumengate is a professional services row for Lumengate in Austin, United States. The amount on this row is 1938.00 USD. It belongs on the Money · Lumengate book and is not reused by another application.'
            ]
        );
        AppointmentLawyerCash::query()->updateOrCreate(
            ['money_title' => 'Appointment Lawyer cash 2 · Leo Oliveira Lumengate · Lumengate'],
            [
                'money_title' => 'Appointment Lawyer cash 2 · Leo Oliveira Lumengate · Lumengate',
                'net_amount' => 1962.00,
                'money_state' => 'sent',
                'late_fee' => 1962.00,
                'approved_flag' => false,
                'money_note' => 'Appointment Lawyer cash 2 · Leo Oliveira Lumengate · Lumengate is a professional services row for Lumengate in Austin, United States. The amount on this row is 1962.00 USD. It belongs on the Money · Lumengate book and is not reused by another application.'
            ]
        );
        AppointmentLawyerCash::query()->updateOrCreate(
            ['money_title' => 'Appointment Lawyer cash 3 · Maya Santos Lumengate · Lumengate'],
            [
                'money_title' => 'Appointment Lawyer cash 3 · Maya Santos Lumengate · Lumengate',
                'net_amount' => 1986.00,
                'money_state' => 'partial',
                'late_fee' => 1986.00,
                'approved_flag' => true,
                'money_note' => 'Appointment Lawyer cash 3 · Maya Santos Lumengate · Lumengate is a professional services row for Lumengate in Austin, United States. The amount on this row is 1986.00 USD. It belongs on the Money · Lumengate book and is not reused by another application.'
            ]
        );
        AppointmentLawyerCash::query()->updateOrCreate(
            ['money_title' => 'Appointment Lawyer cash 4 · Owen Oliveira Lumengate · Lumengate'],
            [
                'money_title' => 'Appointment Lawyer cash 4 · Owen Oliveira Lumengate · Lumengate',
                'net_amount' => 2010.00,
                'money_state' => 'paid',
                'late_fee' => 2010.00,
                'approved_flag' => false,
                'money_note' => 'Appointment Lawyer cash 4 · Owen Oliveira Lumengate · Lumengate is a professional services row for Lumengate in Austin, United States. The amount on this row is 2010.00 USD. It belongs on the Money · Lumengate book and is not reused by another application.'
            ]
        );
        AppointmentLawyerCrew::query()->updateOrCreate(
            ['crew_name' => 'Appointment Lawyer crew 1 · Mateo Santos Lumengate · Lumengate'],
            [
                'crew_name' => 'Appointment Lawyer crew 1 · Mateo Santos Lumengate · Lumengate',
                'hired_on' => '2026-12-11',
                'active_crew' => true,
                'station_name' => 'Mateo Santos Lumengate',
                'overtime_ok' => true,
                'badge_code' => 'Austin Badge 1'
            ]
        );
        AppointmentLawyerCrew::query()->updateOrCreate(
            ['crew_name' => 'Appointment Lawyer crew 2 · Sofia Oliveira Lumengate · Lumengate'],
            [
                'crew_name' => 'Appointment Lawyer crew 2 · Sofia Oliveira Lumengate · Lumengate',
                'hired_on' => '2026-12-12',
                'active_crew' => false,
                'station_name' => 'Sofia Oliveira Lumengate',
                'overtime_ok' => false,
                'badge_code' => 'Austin Badge 2'
            ]
        );
        AppointmentLawyerCrew::query()->updateOrCreate(
            ['crew_name' => 'Appointment Lawyer crew 3 · Camila Santos Lumengate · Lumengate'],
            [
                'crew_name' => 'Appointment Lawyer crew 3 · Camila Santos Lumengate · Lumengate',
                'hired_on' => '2026-12-13',
                'active_crew' => true,
                'station_name' => 'Camila Santos Lumengate',
                'overtime_ok' => true,
                'badge_code' => 'Austin Badge 3'
            ]
        );
        AppointmentLawyerCrew::query()->updateOrCreate(
            ['crew_name' => 'Appointment Lawyer crew 4 · Andre Oliveira Lumengate · Lumengate'],
            [
                'crew_name' => 'Appointment Lawyer crew 4 · Andre Oliveira Lumengate · Lumengate',
                'hired_on' => '2026-12-14',
                'active_crew' => false,
                'station_name' => 'Andre Oliveira Lumengate',
                'overtime_ok' => false,
                'badge_code' => 'Austin Badge 4'
            ]
        );
        AppointmentLawyerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Appointment Lawyer supply 1 · Lucia Santos Lumengate · Lumengate'],
            [
                'supplier_name' => 'Appointment Lawyer supply 1 · Lucia Santos Lumengate · Lumengate',
                'next_delivery' => '2026-12-11',
                'preferred' => true,
                'contact_name' => 'Lucia Santos Lumengate',
                'warehouse_name' => 'Lucia Santos Lumengate',
                'tax_number' => 'Austin Tax number 1'
            ]
        );
        AppointmentLawyerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Appointment Lawyer supply 2 · Diego Oliveira Lumengate · Lumengate'],
            [
                'supplier_name' => 'Appointment Lawyer supply 2 · Diego Oliveira Lumengate · Lumengate',
                'next_delivery' => '2026-12-12',
                'preferred' => false,
                'contact_name' => 'Diego Oliveira Lumengate',
                'warehouse_name' => 'Diego Oliveira Lumengate',
                'tax_number' => 'Austin Tax number 2'
            ]
        );
        AppointmentLawyerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Appointment Lawyer supply 3 · Valentina Santos Lumengate · Lumengate'],
            [
                'supplier_name' => 'Appointment Lawyer supply 3 · Valentina Santos Lumengate · Lumengate',
                'next_delivery' => '2026-12-13',
                'preferred' => true,
                'contact_name' => 'Valentina Santos Lumengate',
                'warehouse_name' => 'Valentina Santos Lumengate',
                'tax_number' => 'Austin Tax number 3'
            ]
        );
        AppointmentLawyerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Appointment Lawyer supply 4 · Noah Oliveira Lumengate · Lumengate'],
            [
                'supplier_name' => 'Appointment Lawyer supply 4 · Noah Oliveira Lumengate · Lumengate',
                'next_delivery' => '2026-12-14',
                'preferred' => false,
                'contact_name' => 'Noah Oliveira Lumengate',
                'warehouse_name' => 'Noah Oliveira Lumengate',
                'tax_number' => 'Austin Tax number 4'
            ]
        );
        AppointmentLawyerDiary::query()->updateOrCreate(
            ['entry_title' => 'Appointment Lawyer diary 1 · Isabella Santos Lumengate · Lumengate'],
            [
                'entry_title' => 'Appointment Lawyer diary 1 · Isabella Santos Lumengate · Lumengate',
                'entry_body' => 'Appointment Lawyer diary 1 · Isabella Santos Lumengate · Lumengate is a professional services row for Lumengate in Austin, United States. The amount on this row is 1971.00 USD. It belongs on the Diary · Lumengate book and is not reused by another application.',
                'severity' => 'info',
                'attachment_ref' => 'Austin File reference 1',
                'cost_impact' => 1971.00,
                'diary_note' => 'Appointment Lawyer diary 1 · Isabella Santos Lumengate · Lumengate is a professional services row for Lumengate in Austin, United States. The amount on this row is 1971.00 USD. It belongs on the Diary · Lumengate book and is not reused by another application.'
            ]
        );
        AppointmentLawyerDiary::query()->updateOrCreate(
            ['entry_title' => 'Appointment Lawyer diary 2 · Leo Oliveira Lumengate · Lumengate'],
            [
                'entry_title' => 'Appointment Lawyer diary 2 · Leo Oliveira Lumengate · Lumengate',
                'entry_body' => 'Appointment Lawyer diary 2 · Leo Oliveira Lumengate · Lumengate is a professional services row for Lumengate in Austin, United States. The amount on this row is 1995.00 USD. It belongs on the Diary · Lumengate book and is not reused by another application.',
                'severity' => 'watch',
                'attachment_ref' => 'Austin File reference 2',
                'cost_impact' => 1995.00,
                'diary_note' => 'Appointment Lawyer diary 2 · Leo Oliveira Lumengate · Lumengate is a professional services row for Lumengate in Austin, United States. The amount on this row is 1995.00 USD. It belongs on the Diary · Lumengate book and is not reused by another application.'
            ]
        );
        AppointmentLawyerDiary::query()->updateOrCreate(
            ['entry_title' => 'Appointment Lawyer diary 3 · Maya Santos Lumengate · Lumengate'],
            [
                'entry_title' => 'Appointment Lawyer diary 3 · Maya Santos Lumengate · Lumengate',
                'entry_body' => 'Appointment Lawyer diary 3 · Maya Santos Lumengate · Lumengate is a professional services row for Lumengate in Austin, United States. The amount on this row is 2019.00 USD. It belongs on the Diary · Lumengate book and is not reused by another application.',
                'severity' => 'act',
                'attachment_ref' => 'Austin File reference 3',
                'cost_impact' => 2019.00,
                'diary_note' => 'Appointment Lawyer diary 3 · Maya Santos Lumengate · Lumengate is a professional services row for Lumengate in Austin, United States. The amount on this row is 2019.00 USD. It belongs on the Diary · Lumengate book and is not reused by another application.'
            ]
        );
        AppointmentLawyerDiary::query()->updateOrCreate(
            ['entry_title' => 'Appointment Lawyer diary 4 · Owen Oliveira Lumengate · Lumengate'],
            [
                'entry_title' => 'Appointment Lawyer diary 4 · Owen Oliveira Lumengate · Lumengate',
                'entry_body' => 'Appointment Lawyer diary 4 · Owen Oliveira Lumengate · Lumengate is a professional services row for Lumengate in Austin, United States. The amount on this row is 2043.00 USD. It belongs on the Diary · Lumengate book and is not reused by another application.',
                'severity' => 'stop',
                'attachment_ref' => 'Austin File reference 4',
                'cost_impact' => 2043.00,
                'diary_note' => 'Appointment Lawyer diary 4 · Owen Oliveira Lumengate · Lumengate is a professional services row for Lumengate in Austin, United States. The amount on this row is 2043.00 USD. It belongs on the Diary · Lumengate book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'appointment-lawyer-open'],
            [
                'title' => 'How Lumengate opens Appointment Lawyer',
                'excerpt' => 'Appointment Lawyer at Lumengate is how a Austin office opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Lumengate in Austin runs Appointment Lawyer from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'appointment-lawyer-monday'],
            [
                'title' => 'Appointment Lawyer Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Appointment Lawyer, then Money · Lumengate, then Diary · Lumengate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
