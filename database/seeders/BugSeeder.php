<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\SoldMedicine;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BugSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $solMedicines = SoldMedicine::all();

        foreach ($solMedicines as $key => $value) {
            $medicine = Medicine::find($value->medicine_id);
            $updateSoldMedicine = SoldMedicine::find($value->id);
            $updateSoldMedicine->net_profit = $medicine->selling_price * $updateSoldMedicine->amount;
            $updateSoldMedicine->save();
        }
    }
}
