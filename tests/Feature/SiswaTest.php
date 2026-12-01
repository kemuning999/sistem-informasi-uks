<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_siswa_with_separated_search_and_filter(): void
    {
        $response = $this->post(route('siswa.store'), [
            'nama' => 'Budi Santoso',
            'kelas' => 'XI D',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081234567890',
        ]);

        $siswa = Siswa::where('nama', 'Budi Santoso')->firstOrFail();
        $response->assertRedirect(route('siswa.show', $siswa));

        Siswa::create([
            'nama' => 'Citra Lestari',
            'kelas' => 'XI B',
            'jurusan' => 'TJKT',
            'jenis_kelamin' => 'Perempuan',
            'no_hp' => null,
        ]);

        // Uji pencarian terpisah
        $this->get(route('siswa.index', ['search' => 'Budi']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Citra Lestari');

        // Uji filter terpisah
        $this->get(route('siswa.index', ['jurusan' => 'TJKT', 'jenis_kelamin' => 'Perempuan']))
            ->assertOk()
            ->assertSee('Citra Lestari')
            ->assertDontSee('Budi Santoso');

        $this->get(route('siswa.show', $siswa))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('PPLG');

        $this->put(route('siswa.update', $siswa), [
            'nama' => 'Budi Santoso Putra',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '081234567899',
        ])->assertRedirect(route('siswa.show', $siswa));

        $this->assertDatabaseHas('siswa', [
            'id' => $siswa->id,
            'nama' => 'Budi Santoso Putra',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'no_hp' => '081234567899',
        ]);

        $this->delete(route('siswa.destroy', $siswa))
            ->assertRedirect(route('siswa.index'));
        $this->assertDatabaseMissing('siswa', ['id' => $siswa->id]);
    }

    public function test_siswa_validation_rejects_missing_and_invalid_fields(): void
    {
        $this->post(route('siswa.store'), [
            'nama' => '',
            'kelas' => '',
            'jurusan' => '',
            'jenis_kelamin' => 'Tidak Diketahui',
            'no_hp' => 'abc-tidak-valid',
        ])->assertSessionHasErrors(['nama', 'kelas', 'jurusan', 'jenis_kelamin', 'no_hp']);

        $this->assertDatabaseCount('siswa', 0);
    }

    public function test_siswa_with_kunjungan_cannot_be_deleted(): void
    {
        $siswa = Siswa::create([
            'nama' => 'Dina Marlina',
            'kelas' => 'XII D',
            'jurusan' => 'AKL',
            'jenis_kelamin' => 'Perempuan',
            'no_hp' => null,
        ]);

        $obat = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 15,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);

        Kunjungan::create([
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'keluhan' => 'Demam ringan',
            'jumlah_obat' => 1,
        ]);

        $this->from(route('siswa.index'))
            ->delete(route('siswa.destroy', $siswa))
            ->assertRedirect(route('siswa.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('siswa', ['id' => $siswa->id]);
    }
}
