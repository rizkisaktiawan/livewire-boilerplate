<?php

namespace Database\Seeders;

use App\Models\BusinessUnit;
use Illuminate\Database\Seeder;

class BusinessUnitSeeder extends Seeder
{
    public function run(): void
    {
        // 1. BMC & Children
        $bmc = BusinessUnit::firstOrCreate(['name' => 'BMC'], [
            'code' => 'BMC',
            'description' => 'Business Unit BMC',
        ]);

        $bmcChildren = ['AMDK', 'Milk Processing', 'Resto', 'Pastry & Bakery', 'Katering'];
        foreach ($bmcChildren as $child) {
            BusinessUnit::firstOrCreate(['name' => $child], [
                'code' => 'BMC-'.strtoupper(str_replace([' ', '&'], ['', ''], $child)),
                'parent_id' => $bmc->id,
            ]);
        }

        // 2. Saripetojo & Children
        $saripetojo = BusinessUnit::firstOrCreate(['name' => 'Saripetojo'], [
            'code' => 'SRP',
            'description' => 'Business Unit Saripetojo',
        ]);

        $saripetojoChildren = ['Bandung', 'Cirebon', 'Sukabumi'];
        foreach ($saripetojoChildren as $child) {
            BusinessUnit::firstOrCreate(['name' => $child], [
                'code' => 'SRP-'.strtoupper(substr($child, 0, 3)),
                'parent_id' => $saripetojo->id,
            ]);
        }

        // 3. Inkaba
        BusinessUnit::firstOrCreate(['name' => 'Inkaba'], [
            'code' => 'INK',
            'description' => 'Business Unit Inkaba',
        ]);
    }
}
