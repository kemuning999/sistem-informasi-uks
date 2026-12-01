@php
    $currentTanggalKadaluarsa = old(
        'tanggal_kadaluarsa',
        isset($obat) && $obat->tanggal_kadaluarsa
            ? $obat->tanggal_kadaluarsa->format('Y-m-d')
            : ''
    );
    $currentKategori = old('kategori', $obat->kategori ?? '');
    $currentSatuan = old('satuan', $obat->satuan ?? '');
    $fotoUrl = isset($obat) ? $obat->getFotoUrl() : null;
@endphp

<div class="form-grid">
    <div class="form-group">
        <label for="nama_obat" class="form-label">
            Nama Obat / Perlengkapan P3K <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="text"
            id="nama_obat"
            name="nama_obat"
            class="form-control"
            value="{{ old('nama_obat', $obat->nama_obat ?? '') }}"
            placeholder="Contoh: Paracetamol"
            required
            @error('nama_obat') aria-invalid="true" aria-describedby="nama_obat-error" @enderror
        >
        @error('nama_obat')
            <span id="nama_obat-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="kategori" class="form-label">
            Kategori <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <select
            id="kategori"
            name="kategori"
            class="form-control"
            required
            @error('kategori') aria-invalid="true" aria-describedby="kategori-error" @enderror
        >
            <option value="">Pilih kategori</option>
            @foreach ($kategoriList as $kategoriItem)
                <option value="{{ $kategoriItem }}" @selected($currentKategori === $kategoriItem)>
                    {{ $kategoriItem }}
                </option>
            @endforeach
            @if ($currentKategori !== '' && ! in_array($currentKategori, $kategoriList, true))
                <option value="{{ $currentKategori }}" selected>{{ $currentKategori }}</option>
            @endif
        </select>
        @error('kategori')
            <span id="kategori-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="jumlah_stok" class="form-label">
            Jumlah Stok <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="number"
            id="jumlah_stok"
            name="jumlah_stok"
            class="form-control"
            min="0"
            max="4294967295"
            step="1"
            inputmode="numeric"
            value="{{ old('jumlah_stok', $obat->jumlah_stok ?? 0) }}"
            required
            @error('jumlah_stok') aria-invalid="true" aria-describedby="jumlah_stok-error" @enderror
        >
        <span class="form-hint">Masukkan bilangan bulat antara 0 sampai 4.294.967.295.</span>
        @error('jumlah_stok')
            <span id="jumlah_stok-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="satuan" class="form-label">
            Satuan <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <select
            id="satuan"
            name="satuan"
            class="form-control"
            required
            @error('satuan') aria-invalid="true" aria-describedby="satuan-error" @enderror
        >
            <option value="">Pilih satuan</option>
            @foreach ($satuanList as $satuanItem)
                <option value="{{ $satuanItem }}" @selected($currentSatuan === $satuanItem)>
                    {{ $satuanItem }}
                </option>
            @endforeach
            @if ($currentSatuan !== '' && ! in_array($currentSatuan, $satuanList, true))
                <option value="{{ $currentSatuan }}" selected>{{ $currentSatuan }}</option>
            @endif
        </select>
        @error('satuan')
            <span id="satuan-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group form-group--full">
        <label for="tanggal_kadaluarsa" class="form-label">
            Tanggal Kedaluwarsa <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="date"
            id="tanggal_kadaluarsa"
            name="tanggal_kadaluarsa"
            class="form-control"
            value="{{ $currentTanggalKadaluarsa }}"
            required
            @error('tanggal_kadaluarsa') aria-invalid="true" aria-describedby="tanggal_kadaluarsa-error" @enderror
        >
        @error('tanggal_kadaluarsa')
            <span id="tanggal_kadaluarsa-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group form-group--full">
        <label for="gambar" class="form-label">Foto Obat (Opsional)</label>
        <input
            type="file"
            id="gambar"
            name="gambar"
            class="form-control"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            aria-describedby="gambar-help @error('gambar') gambar-error @enderror"
            @error('gambar') aria-invalid="true" @enderror
        >
        <span id="gambar-help" class="form-hint">Format yang didukung: JPG, JPEG, PNG, atau WEBP dengan ukuran maksimal 2 MB.</span>
        @error('gambar')
            <span id="gambar-error" class="form-error">{{ $message }}</span>
        @enderror

        @if ($fotoUrl)
            <div style="margin-block-start: 0.75rem;">
                <p class="form-hint" style="margin: 0 0 0.5rem;">Foto saat ini:</p>
                <img
                    id="gambar-preview"
                    src="{{ $fotoUrl }}"
                    data-initial-src="{{ $fotoUrl }}"
                    alt="Foto {{ $obat->nama_obat }}"
                    class="detail-image"
                >
                <div class="checkbox-row" style="margin-block-start: 0.5rem;">
                    <input type="checkbox" id="hapus_gambar" name="hapus_gambar" value="1" @checked(old('hapus_gambar'))>
                    <label for="hapus_gambar">Hapus foto saat ini</label>
                </div>
            </div>
        @else
            <img id="gambar-preview" src="" data-initial-src="" alt="Pratinjau foto obat" class="detail-image" style="margin-block-start: 0.75rem;" hidden>
        @endif
    </div>
</div>
