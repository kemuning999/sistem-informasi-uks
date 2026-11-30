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

    public function test_crud_siswa_and_search_filter(): void
    {
        $response = $this->post(route('siswa.store'), [
            'nis' => '2026990001',
            'nama' => 'Budi Santoso',
            'kelas' => 'X PPLG 1',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Merdeka No. 10',
            'no_telepon' => '081234567890',
        ]);

        $siswa = Siswa::where('nis', '2026990001')->firstOrFail();
        $response->assertRedirect(route('siswa.show', $siswa));

        $this->post(route('siswa.store'), [
            'nis' => '2026990001',
            'nama' => 'Nama Lain',
            'kelas' => 'X PPLG 2',
            'jenis_kelamin' => 'Perempuan',
            'alamat' => 'Jl. Melati No. 5',
        ])->assertSessionHasErrors('nis');

        Siswa::create([
            'nis' => '2026990002',
            'nama' => 'Citra Lestari',
            'kelas' => 'XI TKJ 1',
            'jenis_kelamin' => 'Perempuan',
            'alamat' => 'Jl. Mawar No. 3',
        ]);

        $this->get(route('siswa.index', ['search' => '2026990001']))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Citra Lestari');

        $this->get(route('siswa.index', ['kelas' => 'XI TKJ 1']))
            ->assertOk()
            ->assertSee('Citra Lestari')
            ->assertDontSee('Budi Santoso');

        $this->get(route('siswa.show', $siswa))
            ->assertOk()
            ->assertSee('Budi Santoso');

        $this->put(route('siswa.update', $siswa), [
            'nis' => '2026990001',
            'nama' => 'Budi Santoso Putra',
            'kelas' => 'XI PPLG 1',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Merdeka No. 15',
            'no_telepon' => '081234567899',
        ])->assertRedirect(route('siswa.show', $siswa));

        $this->assertDatabaseHas('siswa', [
            'id' => $siswa->id,
            'nama' => 'Budi Santoso Putra',
            'kelas' => 'XI PPLG 1',
        ]);

        $this->delete(route('siswa.destroy', $siswa))
            ->assertRedirect(route('siswa.index'));
        $this->assertDatabaseMissing('siswa', ['id' => $siswa->id]);
    }

    public function test_siswa_with_kunjungan_cannot_be_deleted(): void
    {
        $siswa = Siswa::create([
            'nis' => '2026990003',
            'nama' => 'Dina Marlina',
            'kelas' => 'XII AKL 1',
            'jenis_kelamin' => 'Perempuan',
            'alamat' => 'Jl. Anggrek No. 2',
        ]);

        $obat = Obat::create([
            'nama_obat' => 'Paracetamol 500 mg',
            'kategori' => 'Obat Bebas',
            'stok' => 15,
            'satuan' => 'Tablet',
        ]);

        Kunjungan::create([
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'keluhan' => 'Demam',
            'tindakan' => 'Istirahat dan minum obat',
            'jumlah_obat' => 1,
        ]);

        $this->from(route('siswa.index'))
            ->delete(route('siswa.destroy', $siswa))
            ->assertRedirect(route('siswa.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('siswa', ['id' => $siswa->id]);
    }
}
