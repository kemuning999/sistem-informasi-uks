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

    public function test_crud_obat_with_image_upload_replacement_and_delete(): void
    {
        Storage::fake('public');

        $file1 = UploadedFile::fake()->image('paracetamol.jpg', 300, 300);

        $response = $this->post(route('obat.store'), [
            'nama_obat' => 'Paracetamol 500 mg',
            'kategori' => 'Obat Bebas',
            'stok' => 25,
            'satuan' => 'Tablet',
            'gambar' => $file1,
            'keterangan' => 'Penurun demam',
        ]);

        $obat = Obat::where('nama_obat', 'Paracetamol 500 mg')->firstOrFail();
        $response->assertRedirect(route('obat.show', $obat));
        $this->assertNotNull($obat->gambar);
        Storage::disk('public')->assertExists($obat->gambar);

        $oldImage = $obat->gambar;
        $file2 = UploadedFile::fake()->image('paracetamol-baru.png', 300, 300);

        $this->put(route('obat.update', $obat), [
            'nama_obat' => 'Paracetamol Sirup',
            'kategori' => 'Obat Bebas',
            'stok' => 8,
            'satuan' => 'Botol',
            'gambar' => $file2,
            'keterangan' => 'Kemasan baru',
        ])->assertRedirect(route('obat.show', $obat));

        $obat->refresh();
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($obat->gambar);

        $this->get(route('obat.index', ['stok_status' => 'menipis']))
            ->assertOk()
            ->assertSee('Paracetamol Sirup');

        $currentImage = $obat->gambar;

        $this->delete(route('obat.destroy', $obat))
            ->assertRedirect(route('obat.index'));

        $this->assertDatabaseMissing('obat', ['id' => $obat->id]);
        Storage::disk('public')->assertMissing($currentImage);
    }

    public function test_obat_validation_rejects_negative_stock_and_invalid_image(): void
    {
        Storage::fake('public');

        $invalidFile = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

        $this->post(route('obat.store'), [
            'nama_obat' => 'Obat Uji',
            'kategori' => 'Obat Bebas',
            'stok' => -5,
            'satuan' => 'Tablet',
            'gambar' => $invalidFile,
        ])->assertSessionHasErrors(['stok', 'gambar']);

        $this->assertDatabaseCount('obat', 0);
    }

    public function test_obat_used_in_kunjungan_cannot_be_deleted_and_keeps_image(): void
    {
        Storage::fake('public');

        $path = UploadedFile::fake()->image('betadine.jpg')->store('obat', 'public');
        $obat = Obat::create([
            'nama_obat' => 'Betadine',
            'kategori' => 'Antiseptik',
            'stok' => 10,
            'satuan' => 'Botol',
            'gambar' => $path,
        ]);

        $siswa = Siswa::create([
            'nis' => '2026990010',
            'nama' => 'Eko Prasetyo',
            'kelas' => 'X PPLG 2',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Sudirman No. 1',
        ]);

        Kunjungan::create([
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'keluhan' => 'Luka lecet',
            'tindakan' => 'Dibersihkan antiseptik',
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
