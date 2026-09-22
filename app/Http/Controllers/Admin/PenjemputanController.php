<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PenjemputanController extends Controller
{
    public function index(Request $request)
    {
        // Kartu ringkasan
        $permintaanBaru = 5;
        $menungguMontir = 2;
        $sedangDijemput = 3;
        $selesaiDiangkut = 24;

        // Batas beban kerja harian per montir
        $kapasitasMaks = 5;

        $penjemputan = collect([
            [
                'id_penjemputan' => 'PJM-042',
                'pelanggan' => 'Farhan Hakim',
                'telepon' => '0812-3456-7890',
                'lokasi' => 'Jl. Margonda Raya No. 45, Depok',
                'motor' => 'Yamaha Lexi (2020)',
                'waktu' => Carbon::parse('2026-02-05 10:00'),
                'montir' => null,
                'status' => 'menunggu',
            ],
            [
                'id_penjemputan' => 'PJM-043',
                'pelanggan' => 'Amelia Putri',
                'telepon' => '0821-9876-5432',
                'lokasi' => 'Perumahan Hijau Indah Blok C/12',
                'motor' => 'Honda Scoopy FI',
                'waktu' => Carbon::parse('2026-02-05 11:30'),
                'montir' => 'Budi Santoso',
                'status' => 'dijemput',
            ],
            [
                'id_penjemputan' => 'PJM-044',
                'pelanggan' => 'Rizky Pratama',
                'telepon' => '0857-1122-3344',
                'lokasi' => 'Apartemen Evenciio Kamar 812',
                'motor' => 'Kawasaki KLX 150',
                'waktu' => Carbon::parse('2026-02-05 13:00'),
                'montir' => 'Andi Wijaya',
                'status' => 'dijemput',
            ],
            [
                'id_penjemputan' => 'PJM-045',
                'pelanggan' => 'Citra Lestari',
                'telepon' => '0813-8899-0011',
                'lokasi' => 'Kost Griya Cantik, Gg. Sawo, Beji',
                'motor' => 'Honda Beat Pop',
                'waktu' => Carbon::parse('2026-02-06 09:00'),
                'montir' => null,
                'status' => 'menunggu',
            ],
            [
                'id_penjemputan' => 'PJM-046',
                'pelanggan' => 'Denny Hidayat',
                'telepon' => '0819-4455-6677',
                'lokasi' => 'Jl. Ridwan Rais No. 88, Beji',
                'motor' => 'Yamaha WR 155R',
                'waktu' => Carbon::parse('2026-02-06 10:30'),
                'montir' => 'Rudi Hermawan',
                'status' => 'selesai',
            ],
        ])->map(fn ($item) => (object) $item);

        // Beban kerja montir; "penuh" dihitung dari kapasitas maksimal
        $montirList = collect([
            ['nama' => 'Budi Santoso', 'beban' => 2],
            ['nama' => 'Andi Wijaya', 'beban' => 4],
            ['nama' => 'Rudi Hermawan', 'beban' => 5],
            ['nama' => 'Aris Prayogo', 'beban' => 1],
        ])->map(function ($item) use ($kapasitasMaks) {
            $item['penuh'] = $item['beban'] >= $kapasitasMaks;

            return (object) $item;
        });

        return view('admin.penjemputan', compact(
            'permintaanBaru',
            'menungguMontir',
            'sedangDijemput',
            'selesaiDiangkut',
            'kapasitasMaks',
            'penjemputan',
            'montirList',
        ));
    }
}