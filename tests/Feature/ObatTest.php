<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ObatTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_obat_with_photo_upload_without_extra_column_and_search_filter(): void
    {
        Storage::fake('public');

        $file1 = UploadedFile::fake()->image('paracetamol.jpg', 300, 300);

        $response = $this->post(route('obat.store'), [
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 25,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
            'gambar' => $file1,
        ]);

        $obat = Obat::where('nama_obat', 'Paracetamol')->firstOrFail();
        $response->assertRedirect(route('obat.show', $obat));
        $firstPhotoPath = $obat->getFotoPath();
        $this->assertNotNull($firstPhotoPath);
        Storage::disk('public')->assertExists($firstPhotoPath);

        $file2 = UploadedFile::fake()->image('paracetamol-baru.png', 300, 300);

        $this->put(route('obat.update', $obat), [
            'nama_obat' => 'Paracetamol Sirup',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 8,
            'satuan' => 'botol',
            'tanggal_kadaluarsa' => now()->addDays(15)->toDateString(),
            'gambar' => $file2,
        ])->assertRedirect(route('obat.show', $obat));

        $obat->refresh();
        $secondPhotoPath = $obat->getFotoPath();
        $this->assertSame("obat/{$obat->id}.png", $secondPhotoPath);
        Storage::disk('public')->assertMissing($firstPhotoPath);
        Storage::disk('public')->assertExists($secondPhotoPath);

        Obat::create([
            'nama_obat' => 'Antasida',
            'kategori' => 'Obat Maag',
            'jumlah_stok' => 30,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => now()->addYear()->toDateString(),
        ]);

        // Uji pencarian terpisah
        $this->get(route('obat.index', ['search' => 'Sirup']))
            ->assertOk()
            ->assertSee('Paracetamol Sirup')
            ->assertDontSee('Antasida');

        // Uji filter terpisah (stok menipis & mendekati kedaluwarsa)
        $this->get(route('obat.index', ['stok_status' => 'menipis']))
            ->assertOk()
            ->assertSee('Paracetamol Sirup')
            ->assertDontSee('Antasida');

        $this->get(route('obat.index', ['kadaluarsa_status' => 'hampir_kadaluarsa']))
            ->assertOk()
            ->assertSee('Paracetamol Sirup')
            ->assertDontSee('Antasida');

        $this->delete(route('obat.destroy', $obat))
            ->assertRedirect(route('obat.index'));

        $this->assertDatabaseMissing('obat', ['id' => $obat->id]);
        Storage::disk('public')->assertMissing($secondPhotoPath);
    }

    public function test_obat_update_can_remove_existing_photo(): void
    {
        Storage::fake('public');

        $obat = Obat::create([
            'nama_obat' => 'Betadine',
            'kategori' => 'Antiseptik',
            'jumlah_stok' => 10,
            'satuan' => 'botol',
            'tanggal_kadaluarsa' => '2027-08-01',
        ]);

        $path = $obat->saveFoto(UploadedFile::fake()->image('betadine.jpg'));
        Storage::disk('public')->assertExists($path);

        $this->put(route('obat.update', $obat), [
            'nama_obat' => 'Betadine',
            'kategori' => 'Antiseptik',
            'jumlah_stok' => 10,
            'satuan' => 'botol',
            'tanggal_kadaluarsa' => '2027-08-01',
            'hapus_gambar' => '1',
        ])->assertRedirect(route('obat.show', $obat));

        Storage::disk('public')->assertMissing($path);
        $this->assertNull($obat->fresh()->getFotoPath());
    }

    public function test_obat_validation_rejects_negative_stock_decimal_letters_overflow_invalid_date_and_invalid_image(): void
    {
        Storage::fake('public');

        $invalidFile = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

        $this->post(route('obat.store'), [
            'nama_obat' => 'Obat Uji',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => -5,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => 'bukan-tanggal',
            'gambar' => $invalidFile,
        ])->assertSessionHasErrors(['jumlah_stok', 'tanggal_kadaluarsa', 'gambar']);

        foreach (['10.5', 'abc', 4294967296, 99999999999] as $invalidStock) {
            $this->post(route('obat.store'), [
                'nama_obat' => 'Obat Uji',
                'kategori' => 'Obat Demam',
                'jumlah_stok' => $invalidStock,
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => '2027-12-31',
            ])->assertSessionHasErrors('jumlah_stok');
        }

        $this->get(route('obat.create'))
            ->assertOk()
            ->assertSee('max="4294967295"', false)
            ->assertSee('data-initial-src=""', false);

        $this->assertDatabaseCount('obat', 0);
    }

    public function test_obat_used_in_kunjungan_cannot_be_deleted_and_keeps_photo(): void
    {
        Storage::fake('public');

        $obat = Obat::create([
            'nama_obat' => 'Plester Luka',
            'kategori' => 'Perlengkapan P3K',
            'jumlah_stok' => 10,
            'satuan' => 'pcs',
            'tanggal_kadaluarsa' => '2028-01-01',
        ]);
        $path = $obat->saveFoto(UploadedFile::fake()->image('plester.jpg'));

        $siswa = Siswa::create([
            'nama' => 'Eko Prasetyo',
            'kelas' => 'XI D',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081200008801',
        ]);

        Kunjungan::create([
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'keluhan' => 'Luka lecet',
            'jumlah_obat' => 1,
        ]);

        $this->from(route('obat.index'))
            ->delete(route('obat.destroy', $obat))
            ->assertRedirect(route('obat.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('obat', ['id' => $obat->id]);
        Storage::disk('public')->assertExists($path);
    }
}
