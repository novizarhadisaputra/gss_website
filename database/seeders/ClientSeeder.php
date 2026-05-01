<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = [
            [
                'name' => 'Dinas Kebudayaan (Disbud) DKI Jakarta',
                'email' => 'disbud@jakarta.go.id',
                'phone' => '0211234567',
                'address' => 'Gedung Dinas Kebudayaan, Jakarta',
            ],
            [
                'name' => 'PT Siemens Energy Indonesia',
                'email' => 'info@siemens-energy.com',
                'phone' => '021-8062-8000',
                'address' => 'Kawasan Industri Pulogadung, Jakarta',
            ],
            [
                'name' => 'PT Hewlett Packard Indonesia',
                'email' => 'contact@hp.com',
                'phone' => '021-2922-3000',
                'address' => 'Prudential Tower, Jakarta',
            ],
            [
                'name' => 'PT Ingredion Indonesia',
                'email' => 'info.indonesia@ingredion.com',
                'phone' => '021-5291-7000',
                'address' => 'Sudirman Central Business District, Jakarta',
            ],
            [
                'name' => 'PT FLSmidth Indonesia',
                'email' => 'fls.indonesia@flsmidth.com',
                'phone' => '021-252-0000',
                'address' => 'Talavera Office Park, Jakarta',
            ],
            [
                'name' => 'PT Vantive Indonesia',
                'email' => 'info@vantive.id',
                'phone' => '021-5082-0000',
                'address' => 'Jakarta South District',
            ],
        ];

        foreach ($clients as $clientData) {
            Client::updateOrCreate(
                ['name' => $clientData['name']],
                $clientData
            );
        }
    }
}
