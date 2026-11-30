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
            placeholder="Contoh: Paracetamol 500 mg"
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
                <option value="{{ $kategoriItem }}" @selected(old('kategori', $obat->kategori ?? '') === $kategoriItem)>
                    {{ $kategoriItem }}
                </option>
            @endforeach
        </select>
        @error('kategori')
            <span id="kategori-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="stok" class="form-label">
            Stok <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="number"
            id="stok"
            name="stok"
            class="form-control"
            min="0"
            step="1"
            inputmode="numeric"
            value="{{ old('stok', $obat->stok ?? 0) }}"
            required
            @error('stok') aria-invalid="true" aria-describedby="stok-error" @enderror
        >
        <span class="form-hint">Masukkan jumlah angka bulat (minimal 0).</span>
        @error('stok')
            <span id="stok-error" class="form-error">{{ $message }}</span>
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
                <option value="{{ $satuanItem }}" @selected(old('satuan', $obat->satuan ?? '') === $satuanItem)>
                    {{ $satuanItem }}
                </option>
            @endforeach
        </select>
        @error('satuan')
            <span id="satuan-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group form-group--full">
        <label for="gambar" class="form-label">Gambar Obat (Opsional)</label>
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

        @if (! empty($obat?->gambar))
            <div style="margin-block-start: 0.75rem;">
                <p class="form-hint" style="margin: 0 0 0.5rem;">Gambar saat ini:</p>
                <img
                    id="gambar-preview"
                    src="{{ asset('storage/' . $obat->gambar) }}"
                    alt="Gambar {{ $obat->nama_obat }}"
                    class="detail-image"
                >
                <div class="checkbox-row" style="margin-block-start: 0.5rem;">
                    <input type="checkbox" id="hapus_gambar" name="hapus_gambar" value="1" @checked(old('hapus_gambar'))>
                    <label for="hapus_gambar">Hapus gambar saat ini</label>
                </div>
            </div>
        @else
            <img id="gambar-preview" src="" alt="Pratinjau gambar obat" class="detail-image" style="margin-block-start: 0.75rem;" hidden>
        @endif
    </div>

    <div class="form-group form-group--full">
        <label for="keterangan" class="form-label">Keterangan / Kegunaan (Opsional)</label>
        <textarea
            id="keterangan"
            name="keterangan"
            class="form-control"
            rows="3"
            placeholder="Catatan aturan pakai atau kegunaan obat"
            @error('keterangan') aria-invalid="true" aria-describedby="keterangan-error" @enderror
        >{{ old('keterangan', $obat->keterangan ?? '') }}</textarea>
        @error('keterangan')
            <span id="keterangan-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>
</div>
