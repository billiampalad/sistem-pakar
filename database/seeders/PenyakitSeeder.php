<?php

namespace Database\Seeders;

use App\Models\Penyakit;
use Illuminate\Database\Seeder;

class PenyakitSeeder extends Seeder
{
    /**
     * Data hama & penyakit daun cabai rawit (data contoh pembelajaran).
     * Sumber: Meilin (2014) BPTP Jambi - Kementan; Sutrawati dkk. (2012) J. Fitopatologi
Indonesia;
     * Sukmawaty dkk. (2026) Teknosains; NMSU Guide H-248 (2025).
     */
    public function run(): void
    {
        $data = [
            [
                'P01',
                'Bercak Daun Cercospora',
                'Jamur Cercospora capsici',
                'penyakit',
                'Bercak bulat coklat pada daun dengan bagian tengah pucat keputihan dan tepi
coklat tua (bercak mata kodok). Bercak tua berlubang, daun menguning lalu rontok.',
                'Buang dan musnahkan daun sakit, gunakan bibit sehat, perbaiki drainase dan jarak
tanam, rotasi dengan tanaman bukan terong-terongan, gunakan fungisida sesuai anjuran bila
serangan berat.'
            ],
            [
                'P02',
                'Virus Kuning (Gemini Virus)',
                'Begomovirus, ditularkan oleh kutu kebul',
                'penyakit',
                'Tulang daun pucuk menguning (vein clearing), daun cekung dan menggulung ke atas,
lalu mengecil dan berwarna kuning terang. Tanaman kerdil dan tidak berbuah.',
                'Kendalikan kutu kebul (perangkap kuning, mulsa perak), cabut dan musnahkan
tanaman sakit, bersihkan gulma inang, gunakan varietas tahan dan pemupukan berimbang.'
            ],
            [
                'P03',
                'Mosaik Virus (CMV / ChiVMV)',
                'Cucumber mosaic virus / Chilli veinal mottle
virus, ditularkan kutu daun',
                'penyakit',
                'Daun belang hijau muda dan hijau tua (mosaik), helai daun menyempit, melepuh
atau berbentuk mangkuk. Tanaman dapat kerdil.',
                'Gunakan benih sehat, cabut tanaman sakit, kendalikan kutu daun, cuci tangan dan
alat setelah menyentuh tanaman sakit, lakukan rotasi tanaman.'
            ],
            [
                'P04',
                'Embun Tepung',
                'Jamur Leveillula taurica (Oidiopsis)',
                'penyakit',
                'Lapisan seperti tepung putih di permukaan bawah daun dan bercak kuning
kecoklatan di permukaan atas. Daun tua terserang lebih dulu lalu gugur.',
                'Buang daun sakit, bersihkan gulma, atur jarak tanam agar sirkulasi udara baik,
semprot fungisida sesuai anjuran sejak gejala awal dan rotasi bahan aktif.'
            ],
            [
                'P05',
                'Layu Fusarium',
                'Jamur Fusarium oxysporum',
                'penyakit',
                'Daun layu dan menguning mulai dari bagian bawah lalu menjalar ke atas. Jaringan
pembuluh batang dan akar berwarna coklat.',
                'Cabut dan musnahkan tanaman sakit, berikan agen hayati Trichoderma atau
Gliocladium, perbaiki drainase, lakukan rotasi tanaman. Fungisida sebagai pilihan terakhir.'
            ],
            [
                'P06',
                'Layu Bakteri',
                'Bakteri Ralstonia solanacearum',
                'penyakit',
                'Tanaman layu mendadak dan permanen walaupun daun masih hijau. Batang yang
dipotong mengeluarkan cairan keruh seperti susu.',
                'Cabut dan musnahkan tanaman sakit, rotasi dengan tanaman bukan terong-terongan,
gunakan benih sehat, sanitasi alat. Bakterisida sebagai pilihan terakhir.'
            ],
            [
                'P07',
                'Hama Thrips',
                'Thrips parvispinus',
                'hama',
                'Bercak keperakan di bawah daun, daun berubah coklat tembaga, mengeriting, lalu
mati.',
                'Gunakan mulsa perak, perangkap warna, tanaman perangkap, sanitasi dan musuh
alami. Insektisida digunakan bila serangan mencapai 15% tanaman contoh.'
            ],
            [
                'P08',
                'Hama Tungau',
                'Polyphagotarsonemus latus dan Tetranychus sp.',
                'hama',
                'Daun muda menebal, berwarna tembaga/kecoklatan, kaku, melengkung ke bawah dan
keriting.',
                'Petik dan musnahkan pucuk terserang, manfaatkan predator Amblyseius sp., gunakan
akarisida terdaftar bila populasi tinggi.'
            ],
            [
                'P09',
                'Hama Kutu Daun',
                'Aphididae (Myzus persicae, Aphis gossypii)',
                'hama',
                'Kutu bergerombol di bawah daun muda/pucuk. Daun mengkerut, keriting, melingkar;
tanaman kerdil.',
                'Manfaatkan musuh alami (kumbang macan, laba-laba), sanitasi, insektisida bila
populasi lebih dari 50 ekor per tanaman.'
            ],
            [
                'P10',
                'Hama Kutu Kebul',
                'Bemisia tabaci',
                'hama',
                'Serangga kecil putih beterbangan saat tanaman digoyang. Embun madu memicu
lapisan hitam jelaga pada daun.',
                'Pasang perangkap kuning, tumpangsari dengan Tagetes (kenikir), manfaatkan musuh
alami, rotasi tanaman. Pestisida selektif sebagai pilihan terakhir.'
            ],
        ];
        foreach ($data as [$kode, $nama, $penyebab, $jenis, $deskripsi, $pengendalian]) {
            Penyakit::updateOrCreate(
                ['kode' => $kode],
                compact('nama', 'penyebab', 'jenis', 'deskripsi', 'pengendalian')
            );
        }
    }
}
