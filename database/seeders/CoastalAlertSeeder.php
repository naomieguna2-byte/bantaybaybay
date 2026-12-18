<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\CoastalAlert;
class CoastalAlertSeeder extends Seeder {
 public function run(): void {
  CoastalAlert::create([
   'title'=>'Red Tide Advisory',
   'category'=>'Red Tide',
   'affected_area'=>'Brgy. San Juan',
   'issued_at'=>now()->toDateString(),
   'description'=>'Avoid harvesting and consuming shellfish from affected coastal areas.',
   'severity'=>'High',
   'is_active'=>true
  ]);
  CoastalAlert::create([
   'title'=>'Storm Surge Warning',
   'category'=>'Storm Surge',
   'affected_area'=>'Coastal Barangays',
   'issued_at'=>now()->toDateString(),
   'description'=>'Follow instructions from local authorities and move away from the shoreline.',
   'severity'=>'High',
   'is_active'=>true
  ]);
 }
}