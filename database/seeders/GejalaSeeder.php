<?php

namespace Database\Seeders;

use App\Models\Gejala;
use Illuminate\Database\Seeder;

class GejalaSeeder extends Seeder
{
    /**
     * Data gejala (fakta) beserta kalimat pertanyaan untuk petani.
     */
    public function run(): void
    {
        $data = [
            ['G01', 'Terdapat bercak bulat berwarna coklat pada daun', 'Apakah ada bercak bulat
berwarna coklat pada daun?'],
            ['G02', 'Tengah bercak pucat keputihan dengan tepi coklat tua (mata kodok)', 'Apakah
bagian tengah bercak berwarna pucat keputihan dengan pinggiran coklat tua (seperti mata
kodok)?'],
            ['G03', 'Bercak yang sudah tua mengering dan berlubang', 'Apakah bercak yang sudah
lama mengering lalu berlubang?'],
            ['G04', 'Daun menguning lalu rontok', 'Apakah daun yang sakit menguning lalu
rontok?'],
            ['G05', 'Tulang daun pucuk tampak menguning', 'Apakah tulang (urat) daun di bagian
pucuk tampak menguning?'],
            ['G06', 'Daun cekung menggulung ke atas dan tulang daun menebal', 'Apakah daun cekung
atau menggulung ke atas dan tulang daunnya menebal?'],
            ['G07', 'Daun mengecil dan berwarna kuning terang', 'Apakah daun mengecil dan
berwarna kuning terang?'],
            ['G08', 'Tanaman kerdil dan pertumbuhan terhambat', 'Apakah tanaman kerdil atau
pertumbuhannya terhambat?'],
            ['G09', 'Daun belang hijau muda dan hijau tua (mosaik)', 'Apakah daun belang-belang
hijau muda dan hijau tua (mosaik)?'],
            ['G10', 'Helai daun menyempit, melepuh, atau berbentuk mangkuk', 'Apakah helai daun
menyempit, melepuh, atau berbentuk seperti mangkuk?'],
            ['G11', 'Lapisan seperti tepung putih di permukaan bawah daun', 'Apakah ada lapisan
seperti tepung putih di permukaan bawah daun?'],
            ['G12', 'Bercak kuning kecoklatan di permukaan atas daun', 'Apakah ada bercak kuning
kecoklatan di permukaan atas daun?'],
            ['G13', 'Daun layu mulai dari bagian bawah lalu menjalar ke atas', 'Apakah daun layu
mulai dari bagian bawah lalu menjalar ke atas?'],
            ['G14', 'Daun menguning sebelum layu', 'Apakah daun menguning sebelum layu?'],
            ['G15', 'Jaringan dalam batang atau akar berwarna coklat', 'Jika batang atau akar
dibelah, apakah bagian dalamnya berwarna coklat?'],
            ['G16', 'Tanaman layu mendadak tetapi daun tetap hijau', 'Apakah tanaman layu
mendadak padahal daunnya masih hijau?'],
            ['G17', 'Potongan batang mengeluarkan cairan keruh seperti susu', 'Jika potongan
batang dicelupkan ke air bening, apakah keluar cairan keruh seperti susu?'],
            ['G18', 'Bercak keperakan di permukaan bawah daun', 'Apakah ada bercak berwarna
keperakan di permukaan bawah daun?'],
            ['G19', 'Daun berwarna coklat tembaga dan mengeriting', 'Apakah daun berubah menjadi
coklat tembaga dan mengeriting?'],
            ['G20', 'Daun menebal, kaku, dan melengkung ke bawah', 'Apakah daun menebal, kaku,
dan melengkung ke bawah?'],
            ['G21', 'Daun muda atau pucuk mengkerut, keriting, dan melingkar', 'Apakah daun muda
atau pucuk mengkerut, keriting, dan melingkar?'],
            ['G22', 'Ada kutu kecil bergerombol di bawah daun muda atau pucuk', 'Apakah ada kutu
kecil (hijau/hitam) bergerombol di bawah daun muda atau pucuk?'],
            ['G23', 'Permukaan daun tertutup lapisan hitam seperti jelaga', 'Apakah permukaan
daun tertutup lapisan hitam seperti jelaga?'],
            ['G24', 'Ada serangga kecil putih beterbangan saat tanaman digoyang', 'Apakah ada
serangga kecil berwarna putih yang beterbangan saat tanaman digoyang?'],
        ];
        foreach ($data as [$kode, $nama, $pertanyaan]) {
            Gejala::updateOrCreate(['kode' => $kode], compact('nama', 'pertanyaan'));
        }
    }
}
