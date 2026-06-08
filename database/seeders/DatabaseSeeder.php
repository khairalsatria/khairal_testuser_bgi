<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('dosen')->insert([
            ['kd_dosen'=>'000001','nama_dosen'=>'EKO PURWANTO, M.Kom',         'alamat'=>'SUKOHARJO', 'created_at'=>now(),'updated_at'=>now()],
            ['kd_dosen'=>'000002','nama_dosen'=>'FAULINDA ELY NASTITI, M.Eng', 'alamat'=>'SUKOHARJO', 'created_at'=>now(),'updated_at'=>now()],
            ['kd_dosen'=>'000003','nama_dosen'=>'JONI MAULINDAR, M.Eng',       'alamat'=>'SURAKARTA', 'created_at'=>now(),'updated_at'=>now()],
            ['kd_dosen'=>'000004','nama_dosen'=>'SRI SUMARLINDA, M.Kom',       'alamat'=>'YOGYAKARTA','created_at'=>now(),'updated_at'=>now()],
        ]);

        DB::table('prodi')->insert([
            ['kd_prodi'=>'01','nama_prodi'=>'SISTEM INFORMASI',     'kd_dosen'=>'000001','created_at'=>now(),'updated_at'=>now()],
            ['kd_prodi'=>'02','nama_prodi'=>'MANAJEMEN INFORMATIKA','kd_dosen'=>'000002','created_at'=>now(),'updated_at'=>now()],
            ['kd_prodi'=>'03','nama_prodi'=>'TEKNIK INFORMATIKA',   'kd_dosen'=>'000003','created_at'=>now(),'updated_at'=>now()],
            ['kd_prodi'=>'04','nama_prodi'=>'TEKNIK KOMPUTER',      'kd_dosen'=>'000004','created_at'=>now(),'updated_at'=>now()],
        ]);

        DB::table('mahasiswa')->insert([
            ['nim'=>'123456001','nama'=>'BUDI SANTOSO', 'alamat'=>'SURAKARTA', 'kd_prodi'=>'01','created_at'=>now(),'updated_at'=>now()],
            ['nim'=>'123456002','nama'=>'SRI WAHYUNI',  'alamat'=>'SURAKARTA', 'kd_prodi'=>'02','created_at'=>now(),'updated_at'=>now()],
            ['nim'=>'123456003','nama'=>'AGUS PRIYANTO','alamat'=>'SUKOHARJO', 'kd_prodi'=>'03','created_at'=>now(),'updated_at'=>now()],
            ['nim'=>'123456004','nama'=>'SRI RAHAYU',   'alamat'=>'SUKOHARJO', 'kd_prodi'=>'04','created_at'=>now(),'updated_at'=>now()],
            ['nim'=>'123456005','nama'=>'DEWI LESTARI', 'alamat'=>'YOGYAKARTA','kd_prodi'=>'01','created_at'=>now(),'updated_at'=>now()],
            ['nim'=>'123456006','nama'=>'SRI MULYANI',  'alamat'=>'SURAKARTA', 'kd_prodi'=>'04','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
