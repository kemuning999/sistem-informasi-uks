<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KunjunganAndExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_kunjungan_stock_lifecycle_on_create_update_delete_and_dashboard(): void
    {
        $siswa = Siswa::create([
            'nis' => '2026990020',
            'nama' => 'Farhan Maulana',
            'kelas' => 'XI PPLG 1',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Hasan Basri No. 12',
        ]);

        $obatA = Obat::create([
            'nama_obat' => 'Paracetamol 500 mg',
            'kategori' => 'Obat Bebas',
            'stok' => 10,
            'satuan' => 'Tablet',
        ]);

        $obatB = Obat::create([
            'nama_obat' => 'Antasida Doen',
            'kategori' => 'Obat Pencernaan',
            'stok' => 3,
            'satuan' => 'Tablet',
        ]);

        $this->post(route('kunjungan.store'), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obatB->id,
            'tanggal_kunjungan' => '2026-11-30',
            'keluhan' => 'Sakit perut',
            'tindakan' => 'Berikan antasida',
            'jumlah_obat' => 5,
        ])->assertSessionHasErrors('jumlah_obat');

        $this->assertSame(3, $obatB->fresh()->stok);
        $this->assertDatabaseCount('kunjungan', 0);

        $this->post(route('kunjungan.store'), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obatA->id,
            'tanggal_kunjungan' => '2026-11-30',
            'keluhan' => 'Demam ringan',
            'tindakan' => 'Istirahat dan obat',
            'jumlah_obat' => 4,
            'keterangan' => 'Pulang setelah pulih',
        ])->assertRedirect();

        $kunjungan = Kunjungan::firstOrFail();
        $this->assertSame(6, $obatA->fresh()->stok);

        $this->put(route('kunjungan.update', $kunjungan), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obatB->id,
            'tanggal_kunjungan' => '2026-11-30',
            'keluhan' => 'Demam ringan',
            'tindakan' => 'Ganti obat',
            'jumlah_obat' => 10,
        ])->assertSessionHasErrors('jumlah_obat');

        $this->assertSame(6, $obatA->fresh()->stok);
        $this->assertSame(3, $obatB->fresh()->stok);
        $this->assertSame($obatA->id, $kunjungan->fresh()->obat_id);

        $this->put(route('kunjungan.update', $kunjungan), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obatB->id,
            'tanggal_kunjungan' => '2026-11-29',
            'keluhan' => 'Nyeri maag',
            'tindakan' => 'Diberikan antasida',
            'jumlah_obat' => 2,
        ])->assertRedirect(route('kunjungan.show', $kunjungan));

        $this->assertSame(10, $obatA->fresh()->stok);
        $this->assertSame(1, $obatB->fresh()->stok);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Farhan Maulana')
            ->assertSee('Antasida Doen');

        $this->get(route('kunjungan.index', [
            'kelas' => 'XI PPLG 1',
            'obat_id' => $obatB->id,
            'tanggal_dari' => '2026-11-29',
            'tanggal_sampai' => '2026-11-29',
        ]))
            ->assertOk()
            ->assertSee('Farhan Maulana');

        $this->get(route('kunjungan.index', ['tanggal_dari' => '2026-11-30']))
            ->assertOk()
            ->assertDontSee('Nyeri maag');

        $this->delete(route('kunjungan.destroy', $kunjungan))
            ->assertRedirect(route('kunjungan.index'));

        $this->assertDatabaseCount('kunjungan', 0);
        $this->assertSame(3, $obatB->fresh()->stok);
    }

    public function test_excel_and_pdf_exports_return_valid_binary_files(): void
    {
        $siswa = Siswa::create([
            'nis' => '2026990030',
            'nama' => 'Gita Permata',
            'kelas' => 'X AKL 1',
            'jenis_kelamin' => 'Perempuan',
            'alamat' => 'Jl. Lambung Mangkurat No. 5',
            'no_telepon' => '081299887766',
        ]);

        $obat = Obat::create([
            'nama_obat' => 'Oralit Sachet',
            'kategori' => 'Obat Pencernaan',
            'stok' => 12,
            'satuan' => 'Sachet',
        ]);

        Kunjungan::create([
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => '2026-11-30',
            'keluhan' => 'Lemas',
            'tindakan' => 'Diberi larutan oralit',
            'jumlah_obat' => 1,
        ]);

        foreach (['siswa.export.excel', 'obat.export.excel', 'kunjungan.export.excel'] as $routeName) {
            $response = $this->get(route($routeName));
            $response->assertOk();
            $file = $response->getFile();
            $this->assertTrue(file_exists($file->getPathname()));
            $bytes = file_get_contents($file->getPathname());
            $this->assertStringStartsWith('PK', $bytes);
        }

        foreach (['siswa.export.pdf', 'obat.export.pdf', 'kunjungan.export.pdf'] as $routeName) {
            $response = $this->get(route($routeName));
            $response->assertOk();
            $response->assertHeader('content-type', 'application/pdf');
            $this->assertStringStartsWith('%PDF-', $response->getContent());
        }
    }
}
