<?php

namespace Tests\Unit;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RelasiModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_schema_matches_pdf_specification_exactly(): void
    {
        $this->assertEqualsCanonicalizing(
            ['id', 'nama', 'kelas', 'jurusan', 'jenis_kelamin', 'no_hp', 'created_at', 'updated_at'],
            Schema::getColumnListing('siswa')
        );

        $this->assertEqualsCanonicalizing(
            ['id', 'nama_obat', 'kategori', 'jumlah_stok', 'satuan', 'tanggal_kadaluarsa', 'created_at', 'updated_at'],
            Schema::getColumnListing('obat')
        );

        $this->assertEqualsCanonicalizing(
            ['id', 'siswa_id', 'obat_id', 'tanggal_kunjungan', 'keluhan', 'jumlah_obat', 'created_at', 'updated_at'],
            Schema::getColumnListing('kunjungan')
        );
    }

    public function test_eloquent_relations_stock_and_expiry_helpers(): void
    {
        $siswa = Siswa::create([
            'nama' => 'Hendra Wijaya',
            'kelas' => 'XI D',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081200009901',
        ]);

        $obatMenipis = Obat::create([
            'nama_obat' => 'Kasa Steril',
            'kategori' => 'Perlengkapan P3K',
            'jumlah_stok' => 5,
            'satuan' => 'pcs',
            'tanggal_kadaluarsa' => now()->addDays(10)->toDateString(),
        ]);

        $obatKadaluarsa = Obat::create([
            'nama_obat' => 'Obat Lama',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 25,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => now()->subDay()->toDateString(),
        ]);

        $kunjungan = Kunjungan::create([
            'siswa_id' => $siswa->id,
            'obat_id' => $obatMenipis->id,
            'tanggal_kunjungan' => '2026-12-01',
            'keluhan' => 'Luka gores',
            'jumlah_obat' => 1,
        ]);

        $this->assertTrue($siswa->kunjungan->contains($kunjungan));
        $this->assertTrue($obatMenipis->kunjungan->contains($kunjungan));
        $this->assertSame($siswa->id, $kunjungan->siswa->id);
        $this->assertSame($obatMenipis->id, $kunjungan->obat->id);
        $this->assertTrue($obatMenipis->isStokMenipis());
        $this->assertTrue($obatMenipis->isHampirKadaluarsa());
        $this->assertFalse($obatMenipis->isKadaluarsa());
        $this->assertFalse($obatKadaluarsa->isStokMenipis());
        $this->assertTrue($obatKadaluarsa->isKadaluarsa());
    }

    public function test_database_seeder_is_idempotent_and_matches_pdf_and_xi_d_students(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(10, Siswa::count());
        $this->assertSame(10, Siswa::where('kelas', 'XI D')->where('jurusan', 'PPLG')->count());
        $this->assertSame(3, Obat::count());
        $this->assertSame(5, Kunjungan::count());

        $this->assertDatabaseHas('obat', [
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 50,
            'satuan' => 'tablet',
        ]);
        $this->assertDatabaseHas('obat', [
            'nama_obat' => 'Antasida',
            'kategori' => 'Obat Maag',
            'jumlah_stok' => 30,
            'satuan' => 'tablet',
        ]);
        $this->assertDatabaseHas('obat', [
            'nama_obat' => 'Plester Luka',
            'kategori' => 'Perlengkapan P3K',
            'jumlah_stok' => 100,
            'satuan' => 'pcs',
        ]);

        $kunjungan = Kunjungan::with(['siswa', 'obat'])->firstOrFail();
        $this->assertNotNull($kunjungan->siswa);
        $this->assertNotNull($kunjungan->obat);
    }
}
