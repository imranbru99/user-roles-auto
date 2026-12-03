<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserRolesAutoRecord;
use App\Models\UserRolesAutoParty;
use App\Models\UserRolesAutoCash;
use App\Models\UserRolesAutoCrew;
use App\Models\UserRolesAutoSupply;
use App\Models\UserRolesAutoDiary;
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
                'name' => 'Stonebarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+96600000762',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@user-roles-auto.test'],
            [
                'name' => 'Omar Farouk Stonebarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+966000007621',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@user-roles-auto.test'],
            [
                'name' => 'Layla Rahal Stonebarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+966000007622',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stonebarn',
            'legal_name' => 'Stonebarn User Roles Auto',
            'tagline' => 'User Roles Auto in Riyadh',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Saudi Arabia',
            'city' => 'Riyadh',
            'currency' => 'SAR',
            'address' => '862 King Fahd Road, Riyadh, Saudi Arabia',
            'timezone' => 'Asia/Riyadh',
            'locale' => 'ar_SA',
            'company_phone' => '+96600000762',
            'company_email' => 'hello@user-roles-auto.test',
            'whatsapp' => '96600000762',
            'service_area' => 'Riyadh, Saudi Arabia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'STON-0762',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                UserRolesAutoRecord::query()->updateOrCreate(
            ['job_card' => 'User Roles Auto record 1 · Omar Farouk Stonebarn · Stonebarn'],
            [
                'job_card' => 'User Roles Auto record 1 · Omar Farouk Stonebarn · Stonebarn',
                'plate_no' => 'Riyadh Plate 1',
                'due_on' => '2026-12-07',
                'money_amount' => 118.00,
                'tax_amount' => 118.00,
                'balance_due' => 118.00
            ]
        );
        UserRolesAutoRecord::query()->updateOrCreate(
            ['job_card' => 'User Roles Auto record 2 · Layla Rahal Stonebarn · Stonebarn'],
            [
                'job_card' => 'User Roles Auto record 2 · Layla Rahal Stonebarn · Stonebarn',
                'plate_no' => 'Riyadh Plate 2',
                'due_on' => '2026-12-08',
                'money_amount' => 142.00,
                'tax_amount' => 142.00,
                'balance_due' => 142.00
            ]
        );
        UserRolesAutoRecord::query()->updateOrCreate(
            ['job_card' => 'User Roles Auto record 3 · Hassan Farouk Stonebarn · Stonebarn'],
            [
                'job_card' => 'User Roles Auto record 3 · Hassan Farouk Stonebarn · Stonebarn',
                'plate_no' => 'Riyadh Plate 3',
                'due_on' => '2026-12-09',
                'money_amount' => 166.00,
                'tax_amount' => 166.00,
                'balance_due' => 166.00
            ]
        );
        UserRolesAutoRecord::query()->updateOrCreate(
            ['job_card' => 'User Roles Auto record 4 · Yara Rahal Stonebarn · Stonebarn'],
            [
                'job_card' => 'User Roles Auto record 4 · Yara Rahal Stonebarn · Stonebarn',
                'plate_no' => 'Riyadh Plate 4',
                'due_on' => '2026-12-10',
                'money_amount' => 190.00,
                'tax_amount' => 190.00,
                'balance_due' => 190.00
            ]
        );
        UserRolesAutoParty::query()->updateOrCreate(
            ['account_name' => 'User Roles Auto party 1 · Karim Farouk Stonebarn · Stonebarn'],
            [
                'account_name' => 'User Roles Auto party 1 · Karim Farouk Stonebarn · Stonebarn',
                'contact_name' => 'Karim Farouk Stonebarn',
                'due_on' => '2026-12-07',
                'window_end' => '2026-12-07 08:15:00',
                'condition_note' => 'User Roles Auto party 1 · Karim Farouk Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 129.00 SAR. It belongs on the Accounts · User Roles Auto book and is not reused by another application.',
                'renewal_on' => '2026-12-07'
            ]
        );
        UserRolesAutoParty::query()->updateOrCreate(
            ['account_name' => 'User Roles Auto party 2 · Hiba Rahal Stonebarn · Stonebarn'],
            [
                'account_name' => 'User Roles Auto party 2 · Hiba Rahal Stonebarn · Stonebarn',
                'contact_name' => 'Hiba Rahal Stonebarn',
                'due_on' => '2026-12-08',
                'window_end' => '2026-12-08 09:15:00',
                'condition_note' => 'User Roles Auto party 2 · Hiba Rahal Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 153.00 SAR. It belongs on the Accounts · User Roles Auto book and is not reused by another application.',
                'renewal_on' => '2026-12-08'
            ]
        );
        UserRolesAutoParty::query()->updateOrCreate(
            ['account_name' => 'User Roles Auto party 3 · Samir Farouk Stonebarn · Stonebarn'],
            [
                'account_name' => 'User Roles Auto party 3 · Samir Farouk Stonebarn · Stonebarn',
                'contact_name' => 'Samir Farouk Stonebarn',
                'due_on' => '2026-12-09',
                'window_end' => '2026-12-09 10:15:00',
                'condition_note' => 'User Roles Auto party 3 · Samir Farouk Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 177.00 SAR. It belongs on the Accounts · User Roles Auto book and is not reused by another application.',
                'renewal_on' => '2026-12-09'
            ]
        );
        UserRolesAutoParty::query()->updateOrCreate(
            ['account_name' => 'User Roles Auto party 4 · Dina Rahal Stonebarn · Stonebarn'],
            [
                'account_name' => 'User Roles Auto party 4 · Dina Rahal Stonebarn · Stonebarn',
                'contact_name' => 'Dina Rahal Stonebarn',
                'due_on' => '2026-12-10',
                'window_end' => '2026-12-10 11:15:00',
                'condition_note' => 'User Roles Auto party 4 · Dina Rahal Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 201.00 SAR. It belongs on the Accounts · User Roles Auto book and is not reused by another application.',
                'renewal_on' => '2026-12-10'
            ]
        );
        UserRolesAutoCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Auto cash 1 · Rashid Farouk Stonebarn · Stonebarn'],
            [
                'reference_code' => 'User Roles Auto cash 1 · Rashid Farouk Stonebarn · Stonebarn',
                'late_fee' => 140.00,
                'money_note' => 'User Roles Auto cash 1 · Rashid Farouk Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 140.00 SAR. It belongs on the Money · Stonebarn book and is not reused by another application.',
                'issued_on' => '2026-12-07',
                'due_on' => '2026-12-07',
                'tax_amount' => 140.00
            ]
        );
        UserRolesAutoCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Auto cash 2 · Salma Rahal Stonebarn · Stonebarn'],
            [
                'reference_code' => 'User Roles Auto cash 2 · Salma Rahal Stonebarn · Stonebarn',
                'late_fee' => 164.00,
                'money_note' => 'User Roles Auto cash 2 · Salma Rahal Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 164.00 SAR. It belongs on the Money · Stonebarn book and is not reused by another application.',
                'issued_on' => '2026-12-08',
                'due_on' => '2026-12-08',
                'tax_amount' => 164.00
            ]
        );
        UserRolesAutoCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Auto cash 3 · Farid Farouk Stonebarn · Stonebarn'],
            [
                'reference_code' => 'User Roles Auto cash 3 · Farid Farouk Stonebarn · Stonebarn',
                'late_fee' => 188.00,
                'money_note' => 'User Roles Auto cash 3 · Farid Farouk Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 188.00 SAR. It belongs on the Money · Stonebarn book and is not reused by another application.',
                'issued_on' => '2026-12-09',
                'due_on' => '2026-12-09',
                'tax_amount' => 188.00
            ]
        );
        UserRolesAutoCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Auto cash 4 · Amira Rahal Stonebarn · Stonebarn'],
            [
                'reference_code' => 'User Roles Auto cash 4 · Amira Rahal Stonebarn · Stonebarn',
                'late_fee' => 212.00,
                'money_note' => 'User Roles Auto cash 4 · Amira Rahal Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 212.00 SAR. It belongs on the Money · Stonebarn book and is not reused by another application.',
                'issued_on' => '2026-12-10',
                'due_on' => '2026-12-10',
                'tax_amount' => 212.00
            ]
        );
        UserRolesAutoCrew::query()->updateOrCreate(
            ['station_name' => 'User Roles Auto crew 1 · Omar Farouk Stonebarn · Stonebarn'],
            [
                'station_name' => 'User Roles Auto crew 1 · Omar Farouk Stonebarn · Stonebarn',
                'skill_name' => 'Omar Farouk Stonebarn',
                'emergency_name' => 'Omar Farouk Stonebarn',
                'shift_name' => 'open',
                'hourly_rate' => 151.00,
                'hours_week' => 44
            ]
        );
        UserRolesAutoCrew::query()->updateOrCreate(
            ['station_name' => 'User Roles Auto crew 2 · Layla Rahal Stonebarn · Stonebarn'],
            [
                'station_name' => 'User Roles Auto crew 2 · Layla Rahal Stonebarn · Stonebarn',
                'skill_name' => 'Layla Rahal Stonebarn',
                'emergency_name' => 'Layla Rahal Stonebarn',
                'shift_name' => 'mid',
                'hourly_rate' => 175.00,
                'hours_week' => 49
            ]
        );
        UserRolesAutoCrew::query()->updateOrCreate(
            ['station_name' => 'User Roles Auto crew 3 · Hassan Farouk Stonebarn · Stonebarn'],
            [
                'station_name' => 'User Roles Auto crew 3 · Hassan Farouk Stonebarn · Stonebarn',
                'skill_name' => 'Hassan Farouk Stonebarn',
                'emergency_name' => 'Hassan Farouk Stonebarn',
                'shift_name' => 'close',
                'hourly_rate' => 199.00,
                'hours_week' => 54
            ]
        );
        UserRolesAutoCrew::query()->updateOrCreate(
            ['station_name' => 'User Roles Auto crew 4 · Yara Rahal Stonebarn · Stonebarn'],
            [
                'station_name' => 'User Roles Auto crew 4 · Yara Rahal Stonebarn · Stonebarn',
                'skill_name' => 'Yara Rahal Stonebarn',
                'emergency_name' => 'Yara Rahal Stonebarn',
                'shift_name' => 'night',
                'hourly_rate' => 223.00,
                'hours_week' => 59
            ]
        );
        UserRolesAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'User Roles Auto supply 1 · Karim Farouk Stonebarn · Stonebarn'],
            [
                'sku_code' => 'User Roles Auto supply 1 · Karim Farouk Stonebarn · Stonebarn',
                'pack_qty' => 44,
                'contact_name' => 'Karim Farouk Stonebarn',
                'contract_until' => '2026-12-07',
                'supply_note' => 'User Roles Auto supply 1 · Karim Farouk Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 162.00 SAR. It belongs on the Suppliers · User Roles Auto book and is not reused by another application.',
                'currency_code' => 'Riyadh Currency 1'
            ]
        );
        UserRolesAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'User Roles Auto supply 2 · Hiba Rahal Stonebarn · Stonebarn'],
            [
                'sku_code' => 'User Roles Auto supply 2 · Hiba Rahal Stonebarn · Stonebarn',
                'pack_qty' => 49,
                'contact_name' => 'Hiba Rahal Stonebarn',
                'contract_until' => '2026-12-08',
                'supply_note' => 'User Roles Auto supply 2 · Hiba Rahal Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 186.00 SAR. It belongs on the Suppliers · User Roles Auto book and is not reused by another application.',
                'currency_code' => 'Riyadh Currency 2'
            ]
        );
        UserRolesAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'User Roles Auto supply 3 · Samir Farouk Stonebarn · Stonebarn'],
            [
                'sku_code' => 'User Roles Auto supply 3 · Samir Farouk Stonebarn · Stonebarn',
                'pack_qty' => 54,
                'contact_name' => 'Samir Farouk Stonebarn',
                'contract_until' => '2026-12-09',
                'supply_note' => 'User Roles Auto supply 3 · Samir Farouk Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 210.00 SAR. It belongs on the Suppliers · User Roles Auto book and is not reused by another application.',
                'currency_code' => 'Riyadh Currency 3'
            ]
        );
        UserRolesAutoSupply::query()->updateOrCreate(
            ['sku_code' => 'User Roles Auto supply 4 · Dina Rahal Stonebarn · Stonebarn'],
            [
                'sku_code' => 'User Roles Auto supply 4 · Dina Rahal Stonebarn · Stonebarn',
                'pack_qty' => 59,
                'contact_name' => 'Dina Rahal Stonebarn',
                'contract_until' => '2026-12-10',
                'supply_note' => 'User Roles Auto supply 4 · Dina Rahal Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 234.00 SAR. It belongs on the Suppliers · User Roles Auto book and is not reused by another application.',
                'currency_code' => 'Riyadh Currency 4'
            ]
        );
        UserRolesAutoDiary::query()->updateOrCreate(
            ['location_name' => 'User Roles Auto diary 1 · Rashid Farouk Stonebarn · Stonebarn'],
            [
                'location_name' => 'User Roles Auto diary 1 · Rashid Farouk Stonebarn · Stonebarn',
                'follow_up_on' => '2026-12-07',
                'severity' => 'info',
                'next_step' => 'Riyadh Next step 1',
                'diary_note' => 'User Roles Auto diary 1 · Rashid Farouk Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 173.00 SAR. It belongs on the Diary · Stonebarn book and is not reused by another application.',
                'happened_at' => '2026-12-07 08:15:00'
            ]
        );
        UserRolesAutoDiary::query()->updateOrCreate(
            ['location_name' => 'User Roles Auto diary 2 · Salma Rahal Stonebarn · Stonebarn'],
            [
                'location_name' => 'User Roles Auto diary 2 · Salma Rahal Stonebarn · Stonebarn',
                'follow_up_on' => '2026-12-08',
                'severity' => 'watch',
                'next_step' => 'Riyadh Next step 2',
                'diary_note' => 'User Roles Auto diary 2 · Salma Rahal Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 197.00 SAR. It belongs on the Diary · Stonebarn book and is not reused by another application.',
                'happened_at' => '2026-12-08 09:15:00'
            ]
        );
        UserRolesAutoDiary::query()->updateOrCreate(
            ['location_name' => 'User Roles Auto diary 3 · Farid Farouk Stonebarn · Stonebarn'],
            [
                'location_name' => 'User Roles Auto diary 3 · Farid Farouk Stonebarn · Stonebarn',
                'follow_up_on' => '2026-12-09',
                'severity' => 'act',
                'next_step' => 'Riyadh Next step 3',
                'diary_note' => 'User Roles Auto diary 3 · Farid Farouk Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 221.00 SAR. It belongs on the Diary · Stonebarn book and is not reused by another application.',
                'happened_at' => '2026-12-09 10:15:00'
            ]
        );
        UserRolesAutoDiary::query()->updateOrCreate(
            ['location_name' => 'User Roles Auto diary 4 · Amira Rahal Stonebarn · Stonebarn'],
            [
                'location_name' => 'User Roles Auto diary 4 · Amira Rahal Stonebarn · Stonebarn',
                'follow_up_on' => '2026-12-10',
                'severity' => 'stop',
                'next_step' => 'Riyadh Next step 4',
                'diary_note' => 'User Roles Auto diary 4 · Amira Rahal Stonebarn · Stonebarn is a automotive row for Stonebarn in Riyadh, Saudi Arabia. The amount on this row is 245.00 SAR. It belongs on the Diary · Stonebarn book and is not reused by another application.',
                'happened_at' => '2026-12-10 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'user-roles-auto-open'],
            [
                'title' => 'How Stonebarn opens User Roles Auto',
                'excerpt' => 'In Riyadh, Stonebarn runs User Roles Auto as the daily book of the garage, from the first quote to the paid invoice.',
                'body' => 'Stonebarn in Riyadh runs User Roles Auto from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'user-roles-auto-monday'],
            [
                'title' => 'User Roles Auto Monday checklist',
                'category' => 'automotive',
                'body' => 'Open User Roles Auto, then Money · Stonebarn, then Diary · Stonebarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
