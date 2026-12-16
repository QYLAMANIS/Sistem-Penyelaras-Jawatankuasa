<?php
namespace Database\Seeders;

use App\Models\Agenda;
use Illuminate\Database\Seeder;

class AgendaSeeder extends Seeder
{
    public function run()
    {
        Agenda::create([
            'title' => 'JAWATANKUASA AKADEMIK FAKULTI SAINS KOMPUTER DAN TEKNOLOGI MAKLUMAT',
            'reference_no' => 'FSKTM/AG/2026/003',
            'department' => 'FSKTM',
            'faculty' => 'FAKULTI SAINS KOMPUTER DAN TEKNOLOGI MAKLUMAT',
            'meeting_date' => '2026-05-19',
            'meeting_time' => '09:15:00',
            'venue' => 'BILIK MESYUARAT UTAMA, ARAS 7, FSKTM',
            'chairperson' => 'Prof. Dr. Ahmad bin Abdullah',
            'sequence_number' => 3,
            'year' => 2026,
            'status' => 'published',
            'items' => [
                ['item_number' => '1', 'title' => 'UCAPAN ALUAN PENGERUSI', 'level' => 1],
                ['item_number' => '2', 'title' => 'PENGESAHAN MINIT MESYUARAT JAWATANKUASA PENGURUSAN FAKULTI BIL. 2/2026', 'level' => 1],
                ['item_number' => '2.1', 'title' => 'MINIT MESYUARAT JKA BIL 2-2026', 'level' => 2],
            ]
        ]);
    }
}