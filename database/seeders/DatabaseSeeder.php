<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ManufacturingGrowthRecord;
use App\Models\ManufacturingGrowthParty;
use App\Models\ManufacturingGrowthCash;
use App\Models\ManufacturingGrowthCrew;
use App\Models\ManufacturingGrowthSupply;
use App\Models\ManufacturingGrowthDiary;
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
                'name' => 'Sablehouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5400000195',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@manufacturing-growth.test'],
            [
                'name' => 'Mateo Duarte Sablehouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+54000001951',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@manufacturing-growth.test'],
            [
                'name' => 'Sofia Cunha Sablehouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+54000001952',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sablehouse',
            'legal_name' => 'Sablehouse Manufacturing Growth',
            'tagline' => 'Manufacturing Growth in Buenos Aires',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Argentina',
            'city' => 'Buenos Aires',
            'currency' => 'ARS',
            'address' => '295 Avenida Corrientes, Buenos Aires, Argentina',
            'timezone' => 'America/Argentina/Buenos_Aires',
            'locale' => 'es_AR',
            'company_phone' => '+5400000195',
            'company_email' => 'hello@manufacturing-growth.test',
            'whatsapp' => '5400000195',
            'service_area' => 'Buenos Aires, Argentina',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'SABL-0195',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ManufacturingGrowthRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Growth record 1 · Mateo Duarte Sablehouse · Sablehouse'],
            [
                'work_order_no' => 'Manufacturing Growth record 1 · Mateo Duarte Sablehouse · Sablehouse',
                'batch_code' => 'Buenos Aires Batch 1',
                'qty_good' => 17,
                'reference_code' => 'Buenos Aires Reference 1',
                'money_amount' => 3745.00,
                'source_name' => 'Mateo Duarte Sablehouse'
            ]
        );
        ManufacturingGrowthRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Growth record 2 · Sofia Cunha Sablehouse · Sablehouse'],
            [
                'work_order_no' => 'Manufacturing Growth record 2 · Sofia Cunha Sablehouse · Sablehouse',
                'batch_code' => 'Buenos Aires Batch 2',
                'qty_good' => 22,
                'reference_code' => 'Buenos Aires Reference 2',
                'money_amount' => 3769.00,
                'source_name' => 'Sofia Cunha Sablehouse'
            ]
        );
        ManufacturingGrowthRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Growth record 3 · Camila Duarte Sablehouse · Sablehouse'],
            [
                'work_order_no' => 'Manufacturing Growth record 3 · Camila Duarte Sablehouse · Sablehouse',
                'batch_code' => 'Buenos Aires Batch 3',
                'qty_good' => 27,
                'reference_code' => 'Buenos Aires Reference 3',
                'money_amount' => 3793.00,
                'source_name' => 'Camila Duarte Sablehouse'
            ]
        );
        ManufacturingGrowthRecord::query()->updateOrCreate(
            ['work_order_no' => 'Manufacturing Growth record 4 · Andre Cunha Sablehouse · Sablehouse'],
            [
                'work_order_no' => 'Manufacturing Growth record 4 · Andre Cunha Sablehouse · Sablehouse',
                'batch_code' => 'Buenos Aires Batch 4',
                'qty_good' => 32,
                'reference_code' => 'Buenos Aires Reference 4',
                'money_amount' => 3817.00,
                'source_name' => 'Andre Cunha Sablehouse'
            ]
        );
        ManufacturingGrowthParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Growth party 1 · Lucia Duarte Sablehouse · Sablehouse'],
            [
                'account_name' => 'Manufacturing Growth party 1 · Lucia Duarte Sablehouse · Sablehouse',
                'contact_name' => 'Lucia Duarte Sablehouse',
                'city_name' => 'Lucia Duarte Sablehouse',
                'owner_name' => 'Lucia Duarte Sablehouse',
                'location_name' => 'Lucia Duarte Sablehouse',
                'sequence_no' => 17
            ]
        );
        ManufacturingGrowthParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Growth party 2 · Diego Cunha Sablehouse · Sablehouse'],
            [
                'account_name' => 'Manufacturing Growth party 2 · Diego Cunha Sablehouse · Sablehouse',
                'contact_name' => 'Diego Cunha Sablehouse',
                'city_name' => 'Diego Cunha Sablehouse',
                'owner_name' => 'Diego Cunha Sablehouse',
                'location_name' => 'Diego Cunha Sablehouse',
                'sequence_no' => 22
            ]
        );
        ManufacturingGrowthParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Growth party 3 · Valentina Duarte Sablehouse · Sablehouse'],
            [
                'account_name' => 'Manufacturing Growth party 3 · Valentina Duarte Sablehouse · Sablehouse',
                'contact_name' => 'Valentina Duarte Sablehouse',
                'city_name' => 'Valentina Duarte Sablehouse',
                'owner_name' => 'Valentina Duarte Sablehouse',
                'location_name' => 'Valentina Duarte Sablehouse',
                'sequence_no' => 27
            ]
        );
        ManufacturingGrowthParty::query()->updateOrCreate(
            ['account_name' => 'Manufacturing Growth party 4 · Noah Cunha Sablehouse · Sablehouse'],
            [
                'account_name' => 'Manufacturing Growth party 4 · Noah Cunha Sablehouse · Sablehouse',
                'contact_name' => 'Noah Cunha Sablehouse',
                'city_name' => 'Noah Cunha Sablehouse',
                'owner_name' => 'Noah Cunha Sablehouse',
                'location_name' => 'Noah Cunha Sablehouse',
                'sequence_no' => 32
            ]
        );
        ManufacturingGrowthCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Growth cash 1 · Isabella Duarte Sablehouse · Sablehouse'],
            [
                'payer_name' => 'Manufacturing Growth cash 1 · Isabella Duarte Sablehouse · Sablehouse',
                'issued_on' => '2026-12-07',
                'paid_amount' => 3767.00,
                'reference_code' => 'Buenos Aires Reference 1',
                'chase_on' => '2026-12-07',
                'approved_flag' => true
            ]
        );
        ManufacturingGrowthCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Growth cash 2 · Leo Cunha Sablehouse · Sablehouse'],
            [
                'payer_name' => 'Manufacturing Growth cash 2 · Leo Cunha Sablehouse · Sablehouse',
                'issued_on' => '2026-12-08',
                'paid_amount' => 3791.00,
                'reference_code' => 'Buenos Aires Reference 2',
                'chase_on' => '2026-12-08',
                'approved_flag' => false
            ]
        );
        ManufacturingGrowthCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Growth cash 3 · Maya Duarte Sablehouse · Sablehouse'],
            [
                'payer_name' => 'Manufacturing Growth cash 3 · Maya Duarte Sablehouse · Sablehouse',
                'issued_on' => '2026-12-09',
                'paid_amount' => 3815.00,
                'reference_code' => 'Buenos Aires Reference 3',
                'chase_on' => '2026-12-09',
                'approved_flag' => true
            ]
        );
        ManufacturingGrowthCash::query()->updateOrCreate(
            ['payer_name' => 'Manufacturing Growth cash 4 · Owen Cunha Sablehouse · Sablehouse'],
            [
                'payer_name' => 'Manufacturing Growth cash 4 · Owen Cunha Sablehouse · Sablehouse',
                'issued_on' => '2026-12-10',
                'paid_amount' => 3839.00,
                'reference_code' => 'Buenos Aires Reference 4',
                'chase_on' => '2026-12-10',
                'approved_flag' => false
            ]
        );
        ManufacturingGrowthCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Growth crew 1 · Mateo Duarte Sablehouse · Sablehouse'],
            [
                'role_title' => 'Manufacturing Growth crew 1 · Mateo Duarte Sablehouse · Sablehouse',
                'shift_name' => 'open',
                'skill_name' => 'Mateo Duarte Sablehouse',
                'review_on' => '2026-12-07',
                'crew_note' => 'Manufacturing Growth crew 1 · Mateo Duarte Sablehouse · Sablehouse is a manufacturing row for Sablehouse in Buenos Aires, Argentina. The amount on this row is 3778.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.',
                'language_name' => 'Mateo Duarte Sablehouse'
            ]
        );
        ManufacturingGrowthCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Growth crew 2 · Sofia Cunha Sablehouse · Sablehouse'],
            [
                'role_title' => 'Manufacturing Growth crew 2 · Sofia Cunha Sablehouse · Sablehouse',
                'shift_name' => 'mid',
                'skill_name' => 'Sofia Cunha Sablehouse',
                'review_on' => '2026-12-08',
                'crew_note' => 'Manufacturing Growth crew 2 · Sofia Cunha Sablehouse · Sablehouse is a manufacturing row for Sablehouse in Buenos Aires, Argentina. The amount on this row is 3802.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.',
                'language_name' => 'Sofia Cunha Sablehouse'
            ]
        );
        ManufacturingGrowthCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Growth crew 3 · Camila Duarte Sablehouse · Sablehouse'],
            [
                'role_title' => 'Manufacturing Growth crew 3 · Camila Duarte Sablehouse · Sablehouse',
                'shift_name' => 'close',
                'skill_name' => 'Camila Duarte Sablehouse',
                'review_on' => '2026-12-09',
                'crew_note' => 'Manufacturing Growth crew 3 · Camila Duarte Sablehouse · Sablehouse is a manufacturing row for Sablehouse in Buenos Aires, Argentina. The amount on this row is 3826.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.',
                'language_name' => 'Camila Duarte Sablehouse'
            ]
        );
        ManufacturingGrowthCrew::query()->updateOrCreate(
            ['role_title' => 'Manufacturing Growth crew 4 · Andre Cunha Sablehouse · Sablehouse'],
            [
                'role_title' => 'Manufacturing Growth crew 4 · Andre Cunha Sablehouse · Sablehouse',
                'shift_name' => 'night',
                'skill_name' => 'Andre Cunha Sablehouse',
                'review_on' => '2026-12-10',
                'crew_note' => 'Manufacturing Growth crew 4 · Andre Cunha Sablehouse · Sablehouse is a manufacturing row for Sablehouse in Buenos Aires, Argentina. The amount on this row is 3850.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.',
                'language_name' => 'Andre Cunha Sablehouse'
            ]
        );
        ManufacturingGrowthSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Growth supply 1 · Lucia Duarte Sablehouse · Sablehouse'],
            [
                'item_name' => 'Manufacturing Growth supply 1 · Lucia Duarte Sablehouse · Sablehouse',
                'pack_qty' => 17,
                'last_cost' => 3789.00,
                'preferred' => true,
                'warehouse_name' => 'Lucia Duarte Sablehouse',
                'tax_number' => 'Buenos Aires Tax number 1'
            ]
        );
        ManufacturingGrowthSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Growth supply 2 · Diego Cunha Sablehouse · Sablehouse'],
            [
                'item_name' => 'Manufacturing Growth supply 2 · Diego Cunha Sablehouse · Sablehouse',
                'pack_qty' => 22,
                'last_cost' => 3813.00,
                'preferred' => false,
                'warehouse_name' => 'Diego Cunha Sablehouse',
                'tax_number' => 'Buenos Aires Tax number 2'
            ]
        );
        ManufacturingGrowthSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Growth supply 3 · Valentina Duarte Sablehouse · Sablehouse'],
            [
                'item_name' => 'Manufacturing Growth supply 3 · Valentina Duarte Sablehouse · Sablehouse',
                'pack_qty' => 27,
                'last_cost' => 3837.00,
                'preferred' => true,
                'warehouse_name' => 'Valentina Duarte Sablehouse',
                'tax_number' => 'Buenos Aires Tax number 3'
            ]
        );
        ManufacturingGrowthSupply::query()->updateOrCreate(
            ['item_name' => 'Manufacturing Growth supply 4 · Noah Cunha Sablehouse · Sablehouse'],
            [
                'item_name' => 'Manufacturing Growth supply 4 · Noah Cunha Sablehouse · Sablehouse',
                'pack_qty' => 32,
                'last_cost' => 3861.00,
                'preferred' => false,
                'warehouse_name' => 'Noah Cunha Sablehouse',
                'tax_number' => 'Buenos Aires Tax number 4'
            ]
        );
        ManufacturingGrowthDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Growth diary 1 · Isabella Duarte Sablehouse · Sablehouse'],
            [
                'owner_name' => 'Manufacturing Growth diary 1 · Isabella Duarte Sablehouse · Sablehouse',
                'follow_up_on' => '2026-12-07',
                'severity' => 'info',
                'attachment_ref' => 'Buenos Aires File reference 1',
                'minutes_spent' => 17,
                'happened_on' => '2026-12-07'
            ]
        );
        ManufacturingGrowthDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Growth diary 2 · Leo Cunha Sablehouse · Sablehouse'],
            [
                'owner_name' => 'Manufacturing Growth diary 2 · Leo Cunha Sablehouse · Sablehouse',
                'follow_up_on' => '2026-12-08',
                'severity' => 'watch',
                'attachment_ref' => 'Buenos Aires File reference 2',
                'minutes_spent' => 22,
                'happened_on' => '2026-12-08'
            ]
        );
        ManufacturingGrowthDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Growth diary 3 · Maya Duarte Sablehouse · Sablehouse'],
            [
                'owner_name' => 'Manufacturing Growth diary 3 · Maya Duarte Sablehouse · Sablehouse',
                'follow_up_on' => '2026-12-09',
                'severity' => 'act',
                'attachment_ref' => 'Buenos Aires File reference 3',
                'minutes_spent' => 27,
                'happened_on' => '2026-12-09'
            ]
        );
        ManufacturingGrowthDiary::query()->updateOrCreate(
            ['owner_name' => 'Manufacturing Growth diary 4 · Owen Cunha Sablehouse · Sablehouse'],
            [
                'owner_name' => 'Manufacturing Growth diary 4 · Owen Cunha Sablehouse · Sablehouse',
                'follow_up_on' => '2026-12-10',
                'severity' => 'stop',
                'attachment_ref' => 'Buenos Aires File reference 4',
                'minutes_spent' => 32,
                'happened_on' => '2026-12-10'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'manufacturing-growth-open'],
            [
                'title' => 'How Sablehouse opens Manufacturing Growth',
                'excerpt' => 'Sablehouse keeps Manufacturing Growth on one screen so a manufacturing team in Buenos Aires can see jobs, stock, and cash together.',
                'body' => 'Sablehouse in Buenos Aires runs Manufacturing Growth from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'manufacturing-growth-monday'],
            [
                'title' => 'Manufacturing Growth Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Manufacturing Growth, then Money · Sablehouse, then Diary · Sablehouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
