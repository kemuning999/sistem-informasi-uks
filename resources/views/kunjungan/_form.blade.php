@php
    $currentSiswaId = old('siswa_id', $kunjungan->siswa_id ?? $selectedSiswaId ?? '');
    $currentObatId = old('obat_id', $kunjungan->obat_id ?? '');
    $currentTanggal = old(
        'tanggal_kunjungan',
        isset($kunjungan) && $kunjungan->tanggal_kunjungan
            ? $kunjungan->tanggal_kunjungan->format('Y-m-d')
            : now()->toDateString()
    );
@endphp

<div class="form-grid">
    <div class="form-group">
        <label for="siswa_id" class="form-label">
            Siswa <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <select
            id="siswa_id"
            name="siswa_id"
            class="form-control"
            required
            @error('siswa_id') aria-invalid="true" aria-describedby="siswa_id-error" @enderror
        >
            <option value="">Pilih siswa</option>
            @foreach ($daftarSiswa as $siswaItem)
                <option value="{{ $siswaItem->id }}" @selected((string) $currentSiswaId === (string) $siswaItem->id)>
                    {{ $siswaItem->nis }} - {{ $siswaItem->nama }} ({{ $siswaItem->kelas }})
                </option>
            @endforeach
        </select>
        @error('siswa_id')
            <span id="siswa_id-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="tanggal_kunjungan" class="form-label">
            Tanggal Kunjungan <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="date"
            id="tanggal_kunjungan"
            name="tanggal_kunjungan"
            class="form-control"
            value="{{ $currentTanggal }}"
            required
            @error('tanggal_kunjungan') aria-invalid="true" aria-describedby="tanggal-error" @enderror
        >
        @error('tanggal_kunjungan')
            <span id="tanggal-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="obat_id" class="form-label">
            Obat / Perlengkapan P3K <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <select
            id="obat_id"
            name="obat_id"
            class="form-control"
            aria-describedby="obat-stok-info @error('obat_id') obat_id-error @enderror"
            required
            @error('obat_id') aria-invalid="true" @enderror
        >
            <option value="">Pilih obat yang diberikan</option>
            @foreach ($daftarObat as $obatItem)
                @php
                    $isCurrentOnEdit = isset($kunjungan) && (int) $kunjungan->obat_id === (int) $obatItem->id;
                @endphp
                <option
                    value="{{ $obatItem->id }}"
                    data-stok="{{ $obatItem->stok }}"
                    data-satuan="{{ $obatItem->satuan }}"
                    @selected((string) $currentObatId === (string) $obatItem->id)
                    @disabled($obatItem->stok === 0 && ! $isCurrentOnEdit)
                >
                    {{ $obatItem->nama_obat }} (Stok: {{ $obatItem->stok }} {{ $obatItem->satuan }})
                </option>
            @endforeach
        </select>
        <span id="obat-stok-info" class="form-hint">Pilih obat untuk melihat sisa stok yang tersedia.</span>
        @error('obat_id')
            <span id="obat_id-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="jumlah_obat" class="form-label">
            Jumlah Obat Diberikan <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="number"
            id="jumlah_obat"
            name="jumlah_obat"
            class="form-control"
            min="1"
            step="1"
            inputmode="numeric"
            value="{{ old('jumlah_obat', $kunjungan->jumlah_obat ?? 1) }}"
            required
            @error('jumlah_obat') aria-invalid="true" aria-describedby="jumlah_obat-error" @enderror
        >
        @if (isset($kunjungan))
            <span class="form-hint">
                Saat diperbarui, stok obat lama ({{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat?->satuan ?? '' }}) dikembalikan terlebih dahulu sebelum dikurangi jumlah baru.
            </span>
        @endif
        @error('jumlah_obat')
            <span id="jumlah_obat-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group form-group--full">
        <label for="keluhan" class="form-label">
            Keluhan Siswa <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <textarea
            id="keluhan"
            name="keluhan"
            class="form-control"
            rows="3"
            placeholder="Jelaskan keluhan yang dialami siswa"
            required
            @error('keluhan') aria-invalid="true" aria-describedby="keluhan-error" @enderror
        >{{ old('keluhan', $kunjungan->keluhan ?? '') }}</textarea>
        @error('keluhan')
            <span id="keluhan-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group form-group--full">
        <label for="tindakan" class="form-label">
            Tindakan Penanganan <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <textarea
            id="tindakan"
            name="tindakan"
            class="form-control"
            rows="3"
            placeholder="Catat penanganan pertama atau tindakan petugas UKS"
            required
            @error('tindakan') aria-invalid="true" aria-describedby="tindakan-error" @enderror
        >{{ old('tindakan', $kunjungan->tindakan ?? '') }}</textarea>
        @error('tindakan')
            <span id="tindakan-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group form-group--full">
        <label for="keterangan" class="form-label">Keterangan Tambahan (Opsional)</label>
        <textarea
            id="keterangan"
            name="keterangan"
            class="form-control"
            rows="2"
            placeholder="Catatan lanjutan, misalnya informasi kepada wali kelas"
            @error('keterangan') aria-invalid="true" aria-describedby="keterangan-error" @enderror
        >{{ old('keterangan', $kunjungan->keterangan ?? '') }}</textarea>
        @error('keterangan')
            <span id="keterangan-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>
</div>
