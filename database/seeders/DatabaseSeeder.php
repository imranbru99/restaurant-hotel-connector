<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RestaurantHotelConnectorRecord;
use App\Models\RestaurantHotelConnectorParty;
use App\Models\RestaurantHotelConnectorCash;
use App\Models\RestaurantHotelConnectorCrew;
use App\Models\RestaurantHotelConnectorSupply;
use App\Models\RestaurantHotelConnectorDiary;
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
                'name' => 'Yarrowmill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9100000600',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@restaurant-hotel-connector.test'],
            [
                'name' => 'Amina Ali Yarrowmill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+91000006001',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@restaurant-hotel-connector.test'],
            [
                'name' => 'Yusuf Akter Yarrowmill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+91000006002',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Yarrowmill',
            'legal_name' => 'Yarrowmill Restaurant Hotel Connector',
            'tagline' => 'Restaurant Hotel Connector in Mumbai',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'India',
            'city' => 'Mumbai',
            'currency' => 'INR',
            'address' => '700 Linking Road, Mumbai, India',
            'timezone' => 'Asia/Kolkata',
            'locale' => 'en_IN',
            'company_phone' => '+9100000600',
            'company_email' => 'hello@restaurant-hotel-connector.test',
            'whatsapp' => '9100000600',
            'service_area' => 'Mumbai, India',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'YARR-0600',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RestaurantHotelConnectorRecord::query()->updateOrCreate(
            ['folio_no' => 'Restaurant Hotel Connector record 1 · Amina Ali Yarrowmill · Yarrowmill'],
            [
                'folio_no' => 'Restaurant Hotel Connector record 1 · Amina Ali Yarrowmill · Yarrowmill',
                'room_code' => 'Mumbai Room 1',
                'checked_in' => true,
                'tax_amount' => 1840.00,
                'balance_due' => 1840.00,
                'source_name' => 'Amina Ali Yarrowmill'
            ]
        );
        RestaurantHotelConnectorRecord::query()->updateOrCreate(
            ['folio_no' => 'Restaurant Hotel Connector record 2 · Yusuf Akter Yarrowmill · Yarrowmill'],
            [
                'folio_no' => 'Restaurant Hotel Connector record 2 · Yusuf Akter Yarrowmill · Yarrowmill',
                'room_code' => 'Mumbai Room 2',
                'checked_in' => false,
                'tax_amount' => 1864.00,
                'balance_due' => 1864.00,
                'source_name' => 'Yusuf Akter Yarrowmill'
            ]
        );
        RestaurantHotelConnectorRecord::query()->updateOrCreate(
            ['folio_no' => 'Restaurant Hotel Connector record 3 · Noor Ali Yarrowmill · Yarrowmill'],
            [
                'folio_no' => 'Restaurant Hotel Connector record 3 · Noor Ali Yarrowmill · Yarrowmill',
                'room_code' => 'Mumbai Room 3',
                'checked_in' => true,
                'tax_amount' => 1888.00,
                'balance_due' => 1888.00,
                'source_name' => 'Noor Ali Yarrowmill'
            ]
        );
        RestaurantHotelConnectorRecord::query()->updateOrCreate(
            ['folio_no' => 'Restaurant Hotel Connector record 4 · Farid Akter Yarrowmill · Yarrowmill'],
            [
                'folio_no' => 'Restaurant Hotel Connector record 4 · Farid Akter Yarrowmill · Yarrowmill',
                'room_code' => 'Mumbai Room 4',
                'checked_in' => false,
                'tax_amount' => 1912.00,
                'balance_due' => 1912.00,
                'source_name' => 'Farid Akter Yarrowmill'
            ]
        );
        RestaurantHotelConnectorParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Hotel Connector party 1 · Hana Ali Yarrowmill · Yarrowmill'],
            [
                'guest_name' => 'Restaurant Hotel Connector party 1 · Hana Ali Yarrowmill · Yarrowmill',
                'folio_no' => 'Mumbai Folio 1',
                'nights' => 62,
                'window_start' => '2026-12-07 08:15:00',
                'balance_due' => 1851.00,
                'renewal_on' => '2026-12-07'
            ]
        );
        RestaurantHotelConnectorParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Hotel Connector party 2 · Imran Akter Yarrowmill · Yarrowmill'],
            [
                'guest_name' => 'Restaurant Hotel Connector party 2 · Imran Akter Yarrowmill · Yarrowmill',
                'folio_no' => 'Mumbai Folio 2',
                'nights' => 67,
                'window_start' => '2026-12-08 09:15:00',
                'balance_due' => 1875.00,
                'renewal_on' => '2026-12-08'
            ]
        );
        RestaurantHotelConnectorParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Hotel Connector party 3 · Sadia Ali Yarrowmill · Yarrowmill'],
            [
                'guest_name' => 'Restaurant Hotel Connector party 3 · Sadia Ali Yarrowmill · Yarrowmill',
                'folio_no' => 'Mumbai Folio 3',
                'nights' => 72,
                'window_start' => '2026-12-09 10:15:00',
                'balance_due' => 1899.00,
                'renewal_on' => '2026-12-09'
            ]
        );
        RestaurantHotelConnectorParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Hotel Connector party 4 · Rahim Akter Yarrowmill · Yarrowmill'],
            [
                'guest_name' => 'Restaurant Hotel Connector party 4 · Rahim Akter Yarrowmill · Yarrowmill',
                'folio_no' => 'Mumbai Folio 4',
                'nights' => 77,
                'window_start' => '2026-12-10 11:15:00',
                'balance_due' => 1923.00,
                'renewal_on' => '2026-12-10'
            ]
        );
        RestaurantHotelConnectorCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Hotel Connector cash 1 · Lamia Ali Yarrowmill · Yarrowmill'],
            [
                'money_title' => 'Restaurant Hotel Connector cash 1 · Lamia Ali Yarrowmill · Yarrowmill',
                'net_amount' => 1862.00,
                'method_name' => 'cash',
                'reference_code' => 'Mumbai Reference 1',
                'chase_on' => '2026-12-07',
                'currency_code' => 'Mumbai Currency 1'
            ]
        );
        RestaurantHotelConnectorCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Hotel Connector cash 2 · Kabir Akter Yarrowmill · Yarrowmill'],
            [
                'money_title' => 'Restaurant Hotel Connector cash 2 · Kabir Akter Yarrowmill · Yarrowmill',
                'net_amount' => 1886.00,
                'method_name' => 'card',
                'reference_code' => 'Mumbai Reference 2',
                'chase_on' => '2026-12-08',
                'currency_code' => 'Mumbai Currency 2'
            ]
        );
        RestaurantHotelConnectorCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Hotel Connector cash 3 · Nusrat Ali Yarrowmill · Yarrowmill'],
            [
                'money_title' => 'Restaurant Hotel Connector cash 3 · Nusrat Ali Yarrowmill · Yarrowmill',
                'net_amount' => 1910.00,
                'method_name' => 'transfer',
                'reference_code' => 'Mumbai Reference 3',
                'chase_on' => '2026-12-09',
                'currency_code' => 'Mumbai Currency 3'
            ]
        );
        RestaurantHotelConnectorCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Hotel Connector cash 4 · Tariq Akter Yarrowmill · Yarrowmill'],
            [
                'money_title' => 'Restaurant Hotel Connector cash 4 · Tariq Akter Yarrowmill · Yarrowmill',
                'net_amount' => 1934.00,
                'method_name' => 'credit',
                'reference_code' => 'Mumbai Reference 4',
                'chase_on' => '2026-12-10',
                'currency_code' => 'Mumbai Currency 4'
            ]
        );
        RestaurantHotelConnectorCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Hotel Connector crew 1 · Amina Ali Yarrowmill · Yarrowmill'],
            [
                'crew_name' => 'Restaurant Hotel Connector crew 1 · Amina Ali Yarrowmill · Yarrowmill',
                'hired_on' => '2026-12-07',
                'hours_week' => 62,
                'active_crew' => true,
                'emergency_name' => 'Amina Ali Yarrowmill',
                'language_name' => 'Amina Ali Yarrowmill'
            ]
        );
        RestaurantHotelConnectorCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Hotel Connector crew 2 · Yusuf Akter Yarrowmill · Yarrowmill'],
            [
                'crew_name' => 'Restaurant Hotel Connector crew 2 · Yusuf Akter Yarrowmill · Yarrowmill',
                'hired_on' => '2026-12-08',
                'hours_week' => 67,
                'active_crew' => false,
                'emergency_name' => 'Yusuf Akter Yarrowmill',
                'language_name' => 'Yusuf Akter Yarrowmill'
            ]
        );
        RestaurantHotelConnectorCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Hotel Connector crew 3 · Noor Ali Yarrowmill · Yarrowmill'],
            [
                'crew_name' => 'Restaurant Hotel Connector crew 3 · Noor Ali Yarrowmill · Yarrowmill',
                'hired_on' => '2026-12-09',
                'hours_week' => 72,
                'active_crew' => true,
                'emergency_name' => 'Noor Ali Yarrowmill',
                'language_name' => 'Noor Ali Yarrowmill'
            ]
        );
        RestaurantHotelConnectorCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Hotel Connector crew 4 · Farid Akter Yarrowmill · Yarrowmill'],
            [
                'crew_name' => 'Restaurant Hotel Connector crew 4 · Farid Akter Yarrowmill · Yarrowmill',
                'hired_on' => '2026-12-10',
                'hours_week' => 77,
                'active_crew' => false,
                'emergency_name' => 'Farid Akter Yarrowmill',
                'language_name' => 'Farid Akter Yarrowmill'
            ]
        );
        RestaurantHotelConnectorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Hotel Connector supply 1 · Hana Ali Yarrowmill · Yarrowmill'],
            [
                'supplier_name' => 'Restaurant Hotel Connector supply 1 · Hana Ali Yarrowmill · Yarrowmill',
                'lead_days' => 62,
                'contact_name' => 'Hana Ali Yarrowmill',
                'contract_until' => '2026-12-07',
                'quality_ok' => true,
                'currency_code' => 'Mumbai Currency 1'
            ]
        );
        RestaurantHotelConnectorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Hotel Connector supply 2 · Imran Akter Yarrowmill · Yarrowmill'],
            [
                'supplier_name' => 'Restaurant Hotel Connector supply 2 · Imran Akter Yarrowmill · Yarrowmill',
                'lead_days' => 67,
                'contact_name' => 'Imran Akter Yarrowmill',
                'contract_until' => '2026-12-08',
                'quality_ok' => false,
                'currency_code' => 'Mumbai Currency 2'
            ]
        );
        RestaurantHotelConnectorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Hotel Connector supply 3 · Sadia Ali Yarrowmill · Yarrowmill'],
            [
                'supplier_name' => 'Restaurant Hotel Connector supply 3 · Sadia Ali Yarrowmill · Yarrowmill',
                'lead_days' => 72,
                'contact_name' => 'Sadia Ali Yarrowmill',
                'contract_until' => '2026-12-09',
                'quality_ok' => true,
                'currency_code' => 'Mumbai Currency 3'
            ]
        );
        RestaurantHotelConnectorSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Hotel Connector supply 4 · Rahim Akter Yarrowmill · Yarrowmill'],
            [
                'supplier_name' => 'Restaurant Hotel Connector supply 4 · Rahim Akter Yarrowmill · Yarrowmill',
                'lead_days' => 77,
                'contact_name' => 'Rahim Akter Yarrowmill',
                'contract_until' => '2026-12-10',
                'quality_ok' => false,
                'currency_code' => 'Mumbai Currency 4'
            ]
        );
        RestaurantHotelConnectorDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Hotel Connector diary 1 · Lamia Ali Yarrowmill · Yarrowmill'],
            [
                'entry_title' => 'Restaurant Hotel Connector diary 1 · Lamia Ali Yarrowmill · Yarrowmill',
                'closed_flag' => true,
                'severity' => 'info',
                'attachment_ref' => 'Mumbai File reference 1',
                'public_flag' => true,
                'diary_note' => 'Restaurant Hotel Connector diary 1 · Lamia Ali Yarrowmill · Yarrowmill is a hospitality row for Yarrowmill in Mumbai, India. The amount on this row is 1895.00 INR. It belongs on the Diary · Yarrowmill book and is not reused by another application.'
            ]
        );
        RestaurantHotelConnectorDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Hotel Connector diary 2 · Kabir Akter Yarrowmill · Yarrowmill'],
            [
                'entry_title' => 'Restaurant Hotel Connector diary 2 · Kabir Akter Yarrowmill · Yarrowmill',
                'closed_flag' => false,
                'severity' => 'watch',
                'attachment_ref' => 'Mumbai File reference 2',
                'public_flag' => false,
                'diary_note' => 'Restaurant Hotel Connector diary 2 · Kabir Akter Yarrowmill · Yarrowmill is a hospitality row for Yarrowmill in Mumbai, India. The amount on this row is 1919.00 INR. It belongs on the Diary · Yarrowmill book and is not reused by another application.'
            ]
        );
        RestaurantHotelConnectorDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Hotel Connector diary 3 · Nusrat Ali Yarrowmill · Yarrowmill'],
            [
                'entry_title' => 'Restaurant Hotel Connector diary 3 · Nusrat Ali Yarrowmill · Yarrowmill',
                'closed_flag' => true,
                'severity' => 'act',
                'attachment_ref' => 'Mumbai File reference 3',
                'public_flag' => true,
                'diary_note' => 'Restaurant Hotel Connector diary 3 · Nusrat Ali Yarrowmill · Yarrowmill is a hospitality row for Yarrowmill in Mumbai, India. The amount on this row is 1943.00 INR. It belongs on the Diary · Yarrowmill book and is not reused by another application.'
            ]
        );
        RestaurantHotelConnectorDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Hotel Connector diary 4 · Tariq Akter Yarrowmill · Yarrowmill'],
            [
                'entry_title' => 'Restaurant Hotel Connector diary 4 · Tariq Akter Yarrowmill · Yarrowmill',
                'closed_flag' => false,
                'severity' => 'stop',
                'attachment_ref' => 'Mumbai File reference 4',
                'public_flag' => false,
                'diary_note' => 'Restaurant Hotel Connector diary 4 · Tariq Akter Yarrowmill · Yarrowmill is a hospitality row for Yarrowmill in Mumbai, India. The amount on this row is 1967.00 INR. It belongs on the Diary · Yarrowmill book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'restaurant-hotel-connector-open'],
            [
                'title' => 'How Yarrowmill opens Restaurant Hotel Connector',
                'excerpt' => 'Yarrowmill in Mumbai: For hospitality in Mumbai, Yarrowmill uses Restaurant Hotel Connector instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Yarrowmill in Mumbai runs Restaurant Hotel Connector from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'restaurant-hotel-connector-monday'],
            [
                'title' => 'Restaurant Hotel Connector Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Restaurant Hotel Connector, then Money · Yarrowmill, then Diary · Yarrowmill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
