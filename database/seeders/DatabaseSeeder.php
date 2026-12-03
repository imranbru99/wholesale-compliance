<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholesaleComplianceRecord;
use App\Models\WholesaleComplianceParty;
use App\Models\WholesaleComplianceCash;
use App\Models\WholesaleComplianceCrew;
use App\Models\WholesaleComplianceSupply;
use App\Models\WholesaleComplianceDiary;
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
                'name' => 'Pebblebarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5700000792',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wholesale-compliance.test'],
            [
                'name' => 'Mateo Costa Pebblebarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+57000007921',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@wholesale-compliance.test'],
            [
                'name' => 'Sofia Almeida Pebblebarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+57000007922',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pebblebarn',
            'legal_name' => 'Pebblebarn Wholesale Compliance',
            'tagline' => 'Wholesale Compliance in Medellin',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Colombia',
            'city' => 'Medellin',
            'currency' => 'COP',
            'address' => '892 Carrera 70, Medellin, Colombia',
            'timezone' => 'America/Bogota',
            'locale' => 'es_CO',
            'company_phone' => '+5700000792',
            'company_email' => 'hello@wholesale-compliance.test',
            'whatsapp' => '5700000792',
            'service_area' => 'Medellin, Colombia',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'PEBB-0792',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WholesaleComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Wholesale Compliance record 1 · Mateo Costa Pebblebarn · Pebblebarn'],
            [
                'control_name' => 'Wholesale Compliance record 1 · Mateo Costa Pebblebarn · Pebblebarn',
                'rule_ref' => 'Medellin Rule reference 1',
                'finding_count' => 74,
                'window_end' => '2026-12-10 08:15:00',
                'approved_flag' => true,
                'source_name' => 'Mateo Costa Pebblebarn'
            ]
        );
        WholesaleComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Wholesale Compliance record 2 · Sofia Almeida Pebblebarn · Pebblebarn'],
            [
                'control_name' => 'Wholesale Compliance record 2 · Sofia Almeida Pebblebarn · Pebblebarn',
                'rule_ref' => 'Medellin Rule reference 2',
                'finding_count' => 79,
                'window_end' => '2026-12-11 09:15:00',
                'approved_flag' => false,
                'source_name' => 'Sofia Almeida Pebblebarn'
            ]
        );
        WholesaleComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Wholesale Compliance record 3 · Camila Costa Pebblebarn · Pebblebarn'],
            [
                'control_name' => 'Wholesale Compliance record 3 · Camila Costa Pebblebarn · Pebblebarn',
                'rule_ref' => 'Medellin Rule reference 3',
                'finding_count' => 84,
                'window_end' => '2026-12-12 10:15:00',
                'approved_flag' => true,
                'source_name' => 'Camila Costa Pebblebarn'
            ]
        );
        WholesaleComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Wholesale Compliance record 4 · Andre Almeida Pebblebarn · Pebblebarn'],
            [
                'control_name' => 'Wholesale Compliance record 4 · Andre Almeida Pebblebarn · Pebblebarn',
                'rule_ref' => 'Medellin Rule reference 4',
                'finding_count' => 89,
                'window_end' => '2026-12-13 11:15:00',
                'approved_flag' => false,
                'source_name' => 'Andre Almeida Pebblebarn'
            ]
        );
        WholesaleComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Compliance party 1 · Lucia Costa Pebblebarn · Pebblebarn'],
            [
                'account_name' => 'Wholesale Compliance party 1 · Lucia Costa Pebblebarn · Pebblebarn',
                'contact_name' => 'Lucia Costa Pebblebarn',
                'priority_band' => 'low',
                'external_ref' => 'Medellin External reference 1',
                'renewal_on' => '2026-12-10',
                'source_name' => 'Lucia Costa Pebblebarn'
            ]
        );
        WholesaleComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Compliance party 2 · Diego Almeida Pebblebarn · Pebblebarn'],
            [
                'account_name' => 'Wholesale Compliance party 2 · Diego Almeida Pebblebarn · Pebblebarn',
                'contact_name' => 'Diego Almeida Pebblebarn',
                'priority_band' => 'normal',
                'external_ref' => 'Medellin External reference 2',
                'renewal_on' => '2026-12-11',
                'source_name' => 'Diego Almeida Pebblebarn'
            ]
        );
        WholesaleComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Compliance party 3 · Valentina Costa Pebblebarn · Pebblebarn'],
            [
                'account_name' => 'Wholesale Compliance party 3 · Valentina Costa Pebblebarn · Pebblebarn',
                'contact_name' => 'Valentina Costa Pebblebarn',
                'priority_band' => 'high',
                'external_ref' => 'Medellin External reference 3',
                'renewal_on' => '2026-12-12',
                'source_name' => 'Valentina Costa Pebblebarn'
            ]
        );
        WholesaleComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Compliance party 4 · Noah Almeida Pebblebarn · Pebblebarn'],
            [
                'account_name' => 'Wholesale Compliance party 4 · Noah Almeida Pebblebarn · Pebblebarn',
                'contact_name' => 'Noah Almeida Pebblebarn',
                'priority_band' => 'urgent',
                'external_ref' => 'Medellin External reference 4',
                'renewal_on' => '2026-12-13',
                'source_name' => 'Noah Almeida Pebblebarn'
            ]
        );
        WholesaleComplianceCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Compliance cash 1 · Isabella Costa Pebblebarn · Pebblebarn'],
            [
                'currency_code' => 'Wholesale Compliance cash 1 · Isabella Costa Pebblebarn · Pebblebarn',
                'late_fee' => 710.00,
                'money_note' => 'Wholesale Compliance cash 1 · Isabella Costa Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 710.00 COP. It belongs on the Money · Pebblebarn book and is not reused by another application.',
                'issued_on' => '2026-12-10',
                'net_amount' => 710.00,
                'paid_amount' => 710.00
            ]
        );
        WholesaleComplianceCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Compliance cash 2 · Leo Almeida Pebblebarn · Pebblebarn'],
            [
                'currency_code' => 'Wholesale Compliance cash 2 · Leo Almeida Pebblebarn · Pebblebarn',
                'late_fee' => 734.00,
                'money_note' => 'Wholesale Compliance cash 2 · Leo Almeida Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 734.00 COP. It belongs on the Money · Pebblebarn book and is not reused by another application.',
                'issued_on' => '2026-12-11',
                'net_amount' => 734.00,
                'paid_amount' => 734.00
            ]
        );
        WholesaleComplianceCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Compliance cash 3 · Maya Costa Pebblebarn · Pebblebarn'],
            [
                'currency_code' => 'Wholesale Compliance cash 3 · Maya Costa Pebblebarn · Pebblebarn',
                'late_fee' => 758.00,
                'money_note' => 'Wholesale Compliance cash 3 · Maya Costa Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 758.00 COP. It belongs on the Money · Pebblebarn book and is not reused by another application.',
                'issued_on' => '2026-12-12',
                'net_amount' => 758.00,
                'paid_amount' => 758.00
            ]
        );
        WholesaleComplianceCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Compliance cash 4 · Owen Almeida Pebblebarn · Pebblebarn'],
            [
                'currency_code' => 'Wholesale Compliance cash 4 · Owen Almeida Pebblebarn · Pebblebarn',
                'late_fee' => 782.00,
                'money_note' => 'Wholesale Compliance cash 4 · Owen Almeida Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 782.00 COP. It belongs on the Money · Pebblebarn book and is not reused by another application.',
                'issued_on' => '2026-12-13',
                'net_amount' => 782.00,
                'paid_amount' => 782.00
            ]
        );
        WholesaleComplianceCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale Compliance crew 1 · Mateo Costa Pebblebarn · Pebblebarn'],
            [
                'station_name' => 'Wholesale Compliance crew 1 · Mateo Costa Pebblebarn · Pebblebarn',
                'overtime_ok' => true,
                'shift_name' => 'open',
                'hired_on' => '2026-12-10',
                'hours_week' => 74,
                'active_crew' => true
            ]
        );
        WholesaleComplianceCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale Compliance crew 2 · Sofia Almeida Pebblebarn · Pebblebarn'],
            [
                'station_name' => 'Wholesale Compliance crew 2 · Sofia Almeida Pebblebarn · Pebblebarn',
                'overtime_ok' => false,
                'shift_name' => 'mid',
                'hired_on' => '2026-12-11',
                'hours_week' => 79,
                'active_crew' => false
            ]
        );
        WholesaleComplianceCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale Compliance crew 3 · Camila Costa Pebblebarn · Pebblebarn'],
            [
                'station_name' => 'Wholesale Compliance crew 3 · Camila Costa Pebblebarn · Pebblebarn',
                'overtime_ok' => true,
                'shift_name' => 'close',
                'hired_on' => '2026-12-12',
                'hours_week' => 84,
                'active_crew' => true
            ]
        );
        WholesaleComplianceCrew::query()->updateOrCreate(
            ['station_name' => 'Wholesale Compliance crew 4 · Andre Almeida Pebblebarn · Pebblebarn'],
            [
                'station_name' => 'Wholesale Compliance crew 4 · Andre Almeida Pebblebarn · Pebblebarn',
                'overtime_ok' => false,
                'shift_name' => 'night',
                'hired_on' => '2026-12-13',
                'hours_week' => 89,
                'active_crew' => false
            ]
        );
        WholesaleComplianceSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Compliance supply 1 · Lucia Costa Pebblebarn · Pebblebarn'],
            [
                'sku_code' => 'Wholesale Compliance supply 1 · Lucia Costa Pebblebarn · Pebblebarn',
                'lead_days' => 74,
                'preferred' => true,
                'quality_ok' => true,
                'supply_note' => 'Wholesale Compliance supply 1 · Lucia Costa Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 732.00 COP. It belongs on the Suppliers · Wholesale Compliance book and is not reused by another application.',
                'tax_number' => 'Medellin Tax number 1'
            ]
        );
        WholesaleComplianceSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Compliance supply 2 · Diego Almeida Pebblebarn · Pebblebarn'],
            [
                'sku_code' => 'Wholesale Compliance supply 2 · Diego Almeida Pebblebarn · Pebblebarn',
                'lead_days' => 79,
                'preferred' => false,
                'quality_ok' => false,
                'supply_note' => 'Wholesale Compliance supply 2 · Diego Almeida Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 756.00 COP. It belongs on the Suppliers · Wholesale Compliance book and is not reused by another application.',
                'tax_number' => 'Medellin Tax number 2'
            ]
        );
        WholesaleComplianceSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Compliance supply 3 · Valentina Costa Pebblebarn · Pebblebarn'],
            [
                'sku_code' => 'Wholesale Compliance supply 3 · Valentina Costa Pebblebarn · Pebblebarn',
                'lead_days' => 84,
                'preferred' => true,
                'quality_ok' => true,
                'supply_note' => 'Wholesale Compliance supply 3 · Valentina Costa Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 780.00 COP. It belongs on the Suppliers · Wholesale Compliance book and is not reused by another application.',
                'tax_number' => 'Medellin Tax number 3'
            ]
        );
        WholesaleComplianceSupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Compliance supply 4 · Noah Almeida Pebblebarn · Pebblebarn'],
            [
                'sku_code' => 'Wholesale Compliance supply 4 · Noah Almeida Pebblebarn · Pebblebarn',
                'lead_days' => 89,
                'preferred' => false,
                'quality_ok' => false,
                'supply_note' => 'Wholesale Compliance supply 4 · Noah Almeida Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 804.00 COP. It belongs on the Suppliers · Wholesale Compliance book and is not reused by another application.',
                'tax_number' => 'Medellin Tax number 4'
            ]
        );
        WholesaleComplianceDiary::query()->updateOrCreate(
            ['next_step' => 'Wholesale Compliance diary 1 · Isabella Costa Pebblebarn · Pebblebarn'],
            [
                'next_step' => 'Wholesale Compliance diary 1 · Isabella Costa Pebblebarn · Pebblebarn',
                'diary_note' => 'Wholesale Compliance diary 1 · Isabella Costa Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 743.00 COP. It belongs on the Diary · Pebblebarn book and is not reused by another application.',
                'happened_at' => '2026-12-10 08:15:00',
                'closed_flag' => true,
                'entry_body' => 'Wholesale Compliance diary 1 · Isabella Costa Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 743.00 COP. It belongs on the Diary · Pebblebarn book and is not reused by another application.',
                'cost_impact' => 743.00
            ]
        );
        WholesaleComplianceDiary::query()->updateOrCreate(
            ['next_step' => 'Wholesale Compliance diary 2 · Leo Almeida Pebblebarn · Pebblebarn'],
            [
                'next_step' => 'Wholesale Compliance diary 2 · Leo Almeida Pebblebarn · Pebblebarn',
                'diary_note' => 'Wholesale Compliance diary 2 · Leo Almeida Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 767.00 COP. It belongs on the Diary · Pebblebarn book and is not reused by another application.',
                'happened_at' => '2026-12-11 09:15:00',
                'closed_flag' => false,
                'entry_body' => 'Wholesale Compliance diary 2 · Leo Almeida Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 767.00 COP. It belongs on the Diary · Pebblebarn book and is not reused by another application.',
                'cost_impact' => 767.00
            ]
        );
        WholesaleComplianceDiary::query()->updateOrCreate(
            ['next_step' => 'Wholesale Compliance diary 3 · Maya Costa Pebblebarn · Pebblebarn'],
            [
                'next_step' => 'Wholesale Compliance diary 3 · Maya Costa Pebblebarn · Pebblebarn',
                'diary_note' => 'Wholesale Compliance diary 3 · Maya Costa Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 791.00 COP. It belongs on the Diary · Pebblebarn book and is not reused by another application.',
                'happened_at' => '2026-12-12 10:15:00',
                'closed_flag' => true,
                'entry_body' => 'Wholesale Compliance diary 3 · Maya Costa Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 791.00 COP. It belongs on the Diary · Pebblebarn book and is not reused by another application.',
                'cost_impact' => 791.00
            ]
        );
        WholesaleComplianceDiary::query()->updateOrCreate(
            ['next_step' => 'Wholesale Compliance diary 4 · Owen Almeida Pebblebarn · Pebblebarn'],
            [
                'next_step' => 'Wholesale Compliance diary 4 · Owen Almeida Pebblebarn · Pebblebarn',
                'diary_note' => 'Wholesale Compliance diary 4 · Owen Almeida Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 815.00 COP. It belongs on the Diary · Pebblebarn book and is not reused by another application.',
                'happened_at' => '2026-12-13 11:15:00',
                'closed_flag' => false,
                'entry_body' => 'Wholesale Compliance diary 4 · Owen Almeida Pebblebarn · Pebblebarn is a wholesale row for Pebblebarn in Medellin, Colombia. The amount on this row is 815.00 COP. It belongs on the Diary · Pebblebarn book and is not reused by another application.',
                'cost_impact' => 815.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'wholesale-compliance-open'],
            [
                'title' => 'How Pebblebarn opens Wholesale Compliance',
                'excerpt' => 'For wholesale in Medellin, Pebblebarn uses Wholesale Compliance instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Pebblebarn in Medellin runs Wholesale Compliance from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'wholesale-compliance-monday'],
            [
                'title' => 'Wholesale Compliance Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Wholesale Compliance, then Money · Pebblebarn, then Diary · Pebblebarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
