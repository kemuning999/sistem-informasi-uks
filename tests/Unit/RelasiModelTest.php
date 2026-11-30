<?php

namespace Tests\Unit;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelasiModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_eloquent_relations_and_low_stock_helper(): void
    {
        $siswa = Siswa::create([
            'nis' => '2026880001',
            'nama' => 'Hendra Wijaya',
            'kelas' => 'XI PPLG 2',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Melati No. 8',
        ]);

        $obatMenipis = Obat::create([
            'nama_obat' => 'Kasa Steril',
            'kategori' => 'Perlengkapan P3K',
            'stok' => 5,
            'satuan' => 'Kotak',
        ]);

        $obatAman = Obat::create([
            'nama_obat' => 'Plester Luka',
            'kategori' => 'Perlengkapan P3K',
            'stok' => 25,
            'satuan' => 'Lembar',
        ]);

        $kunjungan = Kunjungan::create([
            'siswa_id' => $siswa->id,
            'obat_id' => $obatMenipis->id,
            'tanggal_kunjungan' => '2026-11-30',
            'keluhan' => 'Luka gores',
            'tindakan' => 'Tutup luka dengan kasa steril',
            'jumlah_obat' => 1,
        ]);

        $this->assertTrue($siswa->kunjungan->contains($kunjungan));
        $this->assertTrue($obatMenipis->kunjungan->contains($kunjungan));
        $this->assertSame($siswa->id, $kunjungan->siswa->id);
        $this->assertSame($obatMenipis->id, $kunjungan->obat->id);
        $this->assertTrue($obatMenipis->isStokMenipis());
        $this->assertFalse($obatAman->isStokMenipis());
    }

    public function test_database_seeder_is_idempotent_and_seeds_eleven_d_students(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(10, Siswa::count());
        $this->assertSame(10, Siswa::where('kelas', 'XI D')->count());
        $this->assertSame(10, Obat::count());
        $this->assertSame(10, Kunjungan::count());

        $kunjungan = Kunjungan::with(['siswa', 'obat'])->firstOrFail();
        $this->assertNotNull($kunjungan->siswa);
        $this->assertNotNull($kunjungan->obat);
        $this->assertStringContainsString('[Data Demonstrasi', (string) $kunjungan->keterangan);
    }
}
