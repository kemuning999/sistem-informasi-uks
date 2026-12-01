<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class KunjunganAndExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_kunjungan_stock_lifecycle_validation_and_separated_search_filter(): void
    {
        $siswa = Siswa::create([
            'nama' => 'Farhan Maulana',
            'kelas' => 'XI D',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081200001122',
        ]);

        $obatA = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 10,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);

        $obatB = Obat::create([
            'nama_obat' => 'Antasida',
            'kategori' => 'Obat Maag',
            'jumlah_stok' => 3,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-10-15',
        ]);

        // Uji validasi jumlah melebihi stok
        $this->post(route('kunjungan.store'), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obatB->id,
            'tanggal_kunjungan' => '2026-12-01',
            'keluhan' => 'Sakit perut',
            'jumlah_obat' => 5,
        ])->assertSessionHasErrors('jumlah_obat');

        // Uji validasi input kosong
        $this->post(route('kunjungan.store'), [
            'siswa_id' => '',
            'obat_id' => '',
            'tanggal_kunjungan' => '',
            'keluhan' => '',
            'jumlah_obat' => 0,
        ])->assertSessionHasErrors(['siswa_id', 'obat_id', 'tanggal_kunjungan', 'keluhan', 'jumlah_obat']);

        $this->assertSame(3, $obatB->fresh()->jumlah_stok);
        $this->assertDatabaseCount('kunjungan', 0);

        // Create kunjungan
        $this->post(route('kunjungan.store'), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obatA->id,
            'tanggal_kunjungan' => '2026-12-01',
            'keluhan' => 'Demam ringan',
            'jumlah_obat' => 4,
        ])->assertRedirect();

        $kunjungan = Kunjungan::firstOrFail();
        $this->assertSame(6, $obatA->fresh()->jumlah_stok);

        // Update gagal jika stok obat baru kurang -> stok tidak berubah
        $this->put(route('kunjungan.update', $kunjungan), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obatB->id,
            'tanggal_kunjungan' => '2026-12-01',
            'keluhan' => 'Demam ringan',
            'jumlah_obat' => 10,
        ])->assertSessionHasErrors('jumlah_obat');

        $this->assertSame(6, $obatA->fresh()->jumlah_stok);
        $this->assertSame(3, $obatB->fresh()->jumlah_stok);
        $this->assertSame($obatA->id, $kunjungan->fresh()->obat_id);

        // Update berhasil -> stok obat lama kembali, obat baru berkurang
        $this->put(route('kunjungan.update', $kunjungan), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obatB->id,
            'tanggal_kunjungan' => '2026-11-29',
            'keluhan' => 'Nyeri maag',
            'jumlah_obat' => 2,
        ])->assertRedirect(route('kunjungan.show', $kunjungan));

        $this->assertSame(10, $obatA->fresh()->jumlah_stok);
        $this->assertSame(1, $obatB->fresh()->jumlah_stok);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Farhan Maulana')
            ->assertSee('Antasida');

        // Uji pencarian terpisah
        $this->get(route('kunjungan.index', ['search' => 'maag']))
            ->assertOk()
            ->assertSee('Farhan Maulana');

        $this->get(route('kunjungan.index', ['search' => 'tidak-ada-kata']))
            ->assertOk()
            ->assertDontSee('Nyeri maag');

        // Uji filter terpisah
        $this->get(route('kunjungan.index', [
            'kelas' => 'XI D',
            'jurusan' => 'PPLG',
            'obat_id' => $obatB->id,
            'tanggal_dari' => '2026-11-29',
            'tanggal_sampai' => '2026-11-29',
        ]))
            ->assertOk()
            ->assertSee('Farhan Maulana');

        $this->get(route('kunjungan.index', ['tanggal_dari' => '2026-11-30']))
            ->assertOk()
            ->assertDontSee('Nyeri maag');

        // Delete -> stok obat kembali
        $this->delete(route('kunjungan.destroy', $kunjungan))
            ->assertRedirect(route('kunjungan.index'));

        $this->assertDatabaseCount('kunjungan', 0);
        $this->assertSame(3, $obatB->fresh()->jumlah_stok);
    }

    public function test_expired_obat_is_rejected_on_create_and_update_without_corrupting_stock(): void
    {
        $siswa = Siswa::create([
            'nama' => 'Bima Pratama',
            'kelas' => 'XI D',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081200008802',
        ]);

        $obatKadaluarsa = Obat::create([
            'nama_obat' => 'Obat Kadaluarsa',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 15,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => now()->subDay()->toDateString(),
        ]);

        $obatValid = Obat::create([
            'nama_obat' => 'Obat Berlaku',
            'kategori' => 'Obat Maag',
            'jumlah_stok' => 10,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => now()->addMonth()->toDateString(),
        ]);

        // Form menampilkan status kedaluwarsa & opsi kadaluarsa disabled
        $this->get(route('kunjungan.create'))
            ->assertOk()
            ->assertSee('Kedaluwarsa ' . $obatKadaluarsa->tanggal_kadaluarsa->format('d/m/Y'));

        // Request langsung/dimanipulasi untuk tambah kunjungan dengan obat kedaluwarsa harus ditolak
        $this->post(route('kunjungan.store'), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obatKadaluarsa->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'keluhan' => 'Pusing',
            'jumlah_obat' => 2,
        ])->assertSessionHasErrors('obat_id');

        $this->assertDatabaseCount('kunjungan', 0);
        $this->assertSame(15, $obatKadaluarsa->fresh()->jumlah_stok);

        // Buat kunjungan valid terlebih dahulu
        $this->post(route('kunjungan.store'), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obatValid->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'keluhan' => 'Nyeri lambung',
            'jumlah_obat' => 3,
        ])->assertRedirect();

        $kunjungan = Kunjungan::firstOrFail();
        $this->assertSame(7, $obatValid->fresh()->jumlah_stok);

        // Edit kunjungan diarahkan ke obat kedaluwarsa -> ditolak dan stok tidak berubah
        $this->put(route('kunjungan.update', $kunjungan), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obatKadaluarsa->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'keluhan' => 'Coba ganti ke obat kadaluarsa',
            'jumlah_obat' => 2,
        ])->assertSessionHasErrors('obat_id');

        $this->assertSame(7, $obatValid->fresh()->jumlah_stok);
        $this->assertSame(15, $obatKadaluarsa->fresh()->jumlah_stok);
        $this->assertSame($obatValid->id, $kunjungan->fresh()->obat_id);

        // Simulasikan kunjungan lama yang obatnya baru melewati tanggal kedaluwarsa:
        // 1) Jika disimpan tanpa mengganti obat ke yang berlaku -> ditolak & stok tetap konsisten
        $obatValid->update(['tanggal_kadaluarsa' => now()->subDays(2)->toDateString()]);
        $this->put(route('kunjungan.update', $kunjungan), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obatValid->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'keluhan' => 'Edit keluhan saja',
            'jumlah_obat' => 4,
        ])->assertSessionHasErrors('obat_id');
        $this->assertSame(7, $obatValid->fresh()->jumlah_stok);

        // 2) Jika diganti ke obat baru yang masih berlaku -> stok obat lama kembali (7+3=10) dan obat baru berkurang
        $obatPengganti = Obat::create([
            'nama_obat' => 'Obat Pengganti',
            'kategori' => 'Obat Maag',
            'jumlah_stok' => 20,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => now()->addMonths(6)->toDateString(),
        ]);

        $this->put(route('kunjungan.update', $kunjungan), [
            'siswa_id' => $siswa->id,
            'obat_id' => $obatPengganti->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'keluhan' => 'Ganti ke obat yang masih berlaku',
            'jumlah_obat' => 2,
        ])->assertRedirect(route('kunjungan.show', $kunjungan));

        $this->assertSame(10, $obatValid->fresh()->jumlah_stok);
        $this->assertSame(18, $obatPengganti->fresh()->jumlah_stok);
    }

    public function test_excel_and_pdf_exports_return_valid_binary_files(): void
    {
        $siswa = Siswa::create([
            'nama' => 'Gita Permata',
            'kelas' => 'XI D',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Perempuan',
            'no_hp' => '081299887766',
        ]);

        $obat = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 12,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);

        Kunjungan::create([
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => '2026-12-01',
            'keluhan' => 'Lemas dan pusing',
            'jumlah_obat' => 1,
        ]);

        foreach ([
            ['siswa.export.excel', ['search' => 'Gita']],
            ['obat.export.excel', ['kategori' => 'Obat Demam']],
            ['kunjungan.export.excel', ['jurusan' => 'PPLG']],
        ] as [$routeName, $params]) {
            $response = $this->get(route($routeName, $params));
            $response->assertOk();
            $file = $response->getFile();
            $this->assertTrue(file_exists($file->getPathname()));
            $bytes = file_get_contents($file->getPathname());
            $this->assertStringStartsWith('PK', $bytes);

            $sheet = IOFactory::load($file->getPathname())->getActiveSheet();
            if ($routeName === 'siswa.export.excel') {
                $this->assertSame('No. HP', $sheet->getCell('F1')->getValue());
                $this->assertSame('081299887766', $sheet->getCell('F2')->getValue());
                $this->assertSame(DataType::TYPE_STRING, $sheet->getCell('F2')->getDataType());
            } elseif ($routeName === 'obat.export.excel') {
                $this->assertSame('Jumlah Stok', $sheet->getCell('D1')->getValue());
                $this->assertSame(12, $sheet->getCell('D2')->getValue());
                $this->assertSame('31/12/2027', $sheet->getCell('G2')->getValue());
            } elseif ($routeName === 'kunjungan.export.excel') {
                $this->assertSame('Keluhan', $sheet->getCell('F1')->getValue());
                $this->assertSame('Lemas dan pusing', $sheet->getCell('F2')->getValue());
            }
        }

        foreach ([
            ['siswa.export.pdf', ['kelas' => 'XI D']],
            ['obat.export.pdf', ['search' => 'Paracetamol']],
            ['kunjungan.export.pdf', ['tanggal_dari' => '2026-12-01']],
        ] as [$routeName, $params]) {
            $response = $this->get(route($routeName, $params));
            $response->assertOk();
            $response->assertHeader('content-type', 'application/pdf');
            $this->assertStringStartsWith('%PDF-', $response->getContent());
        }
    }
}
