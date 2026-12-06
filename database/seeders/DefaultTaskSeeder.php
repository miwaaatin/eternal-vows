<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;

class DefaultTaskSeeder extends Seeder
{
    public function run()
    {
        $users = User::all(); // Give the list to everyone
        
        foreach ($users as $user) {
            $weddingDate = Carbon::parse($user->wedding_date ?? now());

            $checklistData = [
                // 12 Months Before
                ['item' => 'Tentukan bajet keseluruhan & jumlah tetamu', 'cat' => '12_months', 'sub' => 12, 'unit' => 'month'],
                ['item' => 'Pilih tema & palet warna majlis', 'cat' => '12_months', 'sub' => 12, 'unit' => 'month'],
                ['item' => 'Tempah lokasi majlis (Nikah & Sanding)', 'cat' => '12_months', 'sub' => 11, 'unit' => 'month'],
                ['item' => 'Cari & tempah Jurugambar/Videogarfer', 'cat' => '12_months', 'sub' => 10, 'unit' => 'month'],
                ['item' => 'Survey pakej katering (Halal & berkualiti)', 'cat' => '12_months', 'sub' => 10, 'unit' => 'month'],

                // 6 Months Before
                ['item' => 'Hadiri Kursus Pra-Perkahwinan', 'cat' => '6_months', 'sub' => 6, 'unit' => 'month'],
                ['item' => 'Tempah Mak Andam / MUA', 'cat' => '6_months', 'sub' => 6, 'unit' => 'month'],
                ['item' => 'Reka & tempah kad jemputan (Fizikal/Digital)', 'cat' => '6_months', 'sub' => 5, 'unit' => 'month'],
                ['item' => 'Beli barang untuk Dulang Hantaran', 'cat' => '6_months', 'sub' => 5, 'unit' => 'month'],
                ['item' => 'Tempah busana pengantin (Nikah/Sanding)', 'cat' => '6_months', 'sub' => 4, 'unit' => 'month'],

                // 3 Months Before
                ['item' => 'Mohon kebenaran berkahwin (Pejabat Agama)', 'cat' => '3_months', 'sub' => 3, 'unit' => 'month'],
                ['item' => 'Uruskan pemeriksaan kesihatan (HIV Test)', 'cat' => '3_months', 'sub' => 3, 'unit' => 'month'],
                ['item' => 'Finalize senarai jemputan & alamat', 'cat' => '3_months', 'sub' => 2, 'unit' => 'month'],
                ['item' => 'Beli cincin perkahwinan', 'cat' => '3_months', 'sub' => 2, 'unit' => 'month'],
                ['item' => 'Pilih pengapit & bridesmaids', 'cat' => '3_months', 'sub' => 2, 'unit' => 'month'],

                // 2 Weeks Before
                ['item' => 'Sahkah jumlah tetamu dengan katering', 'cat' => '2_weeks', 'sub' => 14, 'unit' => 'day'],
                ['item' => 'Sediakan pelan kedudukan tetamu (Seating Plan)', 'cat' => '2_weeks', 'sub' => 12, 'unit' => 'day'],
                ['item' => 'Fitting terakhir baju pengantin', 'cat' => '2_weeks', 'sub' => 10, 'unit' => 'day'],
                ['item' => 'Siapkan cenderahati tetamu (Door gifts)', 'cat' => '2_weeks', 'sub' => 10, 'unit' => 'day'],
                ['item' => 'Sahkah kehadiran Tok Kadi/Saksi', 'cat' => '2_weeks', 'sub' => 7, 'unit' => 'day'],

                // 1 Week Before
                ['item' => 'Sediakan bayaran baki untuk vendor (Sampul)', 'cat' => '1_week', 'sub' => 5, 'unit' => 'day'],
                ['item' => 'Ambil baju pengantin yang telah siap', 'cat' => '1_week', 'sub' => 4, 'unit' => 'day'],
                ['item' => 'Packing beg untuk bermalam di hotel/lokasi', 'cat' => '1_week', 'sub' => 3, 'unit' => 'day'],
                ['item' => 'Pastikan Dulang Hantaran sudah siap digubah', 'cat' => '1_week', 'sub' => 2, 'unit' => 'day'],
                ['item' => 'Manicure/Pedicure & Facial terakhir', 'cat' => '1_week', 'sub' => 2, 'unit' => 'day'],

                // D-day (The Wedding Day)
                ['item' => 'Sarapan pagi yang mencukupi', 'cat' => 'day_of', 'sub' => 0, 'unit' => 'day'],
                ['item' => 'Serahkan sampul bayaran vendor kepada Best Man/Maid of Honor', 'cat' => 'day_of', 'sub' => 0, 'unit' => 'day'],
                ['item' => 'Pastikan cincin & dokumen nikah sedia dibawa ke lokasi', 'cat' => 'day_of', 'sub' => 0, 'unit' => 'day'],
                ['item' => 'Sahkan kehadiran Tok Kadi & Saksi 1 jam sebelum majlis', 'cat' => 'day_of', 'sub' => 0, 'unit' => 'day'],
                ['item' => 'Bertenang & nikmati hari bahagia anda!', 'cat' => 'day_of', 'sub' => 0, 'unit' => 'day']
            ];

            foreach ($checklistData as $task) {
                $due = ($task['unit'] == 'month') 
                    ? $weddingDate->copy()->subMonths($task['sub'])
                    : $weddingDate->copy()->subDays($task['sub']);

                Task::create([
                    'user_id' => $user->id,
                    'item' => $task['item'],
                    'due_date' => $due,
                    'category' => $task['cat'],
                    'status' => 'Not Yet'
                ]);
            }
        }
    }
}
