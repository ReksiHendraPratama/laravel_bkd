<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class AbsensiSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        $users = User::where('role', 'user')->get();

        
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();
        $period = CarbonPeriod::create($startDate, $endDate);

        // Pembobotan status 
        $statusList = ['H', 'H', 'H','H','H', 'H','I','TK'];

        $dataAbsensi = [];
        $now = now();

        foreach ($users as $user) {
            foreach ($period as $date) {
                // Lewati hari Sabtu dan Minggu
                if ($date->isWeekend()) {
                    continue;
                }

                $dataAbsensi[] = [
                    'user_id' => $user->id,
                    'tanggal' => $date->format('Y-m-d'),
                    'status' => $faker->randomElement($statusList),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        // bulk insert
        foreach (array_chunk($dataAbsensi, 500) as $chunk) {
            DB::table('absensi')->insert($chunk);
        }
    }
}
