<div class="form-grid">
    <div class="form-group">
        <label for="nis" class="form-label">
            NIS <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="text"
            id="nis"
            name="nis"
            class="form-control"
            value="{{ old('nis', $siswa->nis ?? '') }}"
            placeholder="Contoh: 2026100105"
            inputmode="numeric"
            autocapitalize="none"
            spellcheck="false"
            required
            @error('nis') aria-invalid="true" aria-describedby="nis-error" @enderror
        >
        @error('nis')
            <span id="nis-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="nama" class="form-label">
            Nama Lengkap <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="text"
            id="nama"
            name="nama"
            class="form-control"
            value="{{ old('nama', $siswa->nama ?? '') }}"
            placeholder="Nama lengkap siswa"
            autocomplete="name"
            required
            @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror
        >
        @error('nama')
            <span id="nama-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="kelas" class="form-label">
            Kelas <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="text"
            id="kelas"
            name="kelas"
            class="form-control"
            value="{{ old('kelas', $siswa->kelas ?? '') }}"
            placeholder="Contoh: X PPLG 1"
            required
            @error('kelas') aria-invalid="true" aria-describedby="kelas-error" @enderror
        >
        @error('kelas')
            <span id="kelas-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="jenis_kelamin" class="form-label">
            Jenis Kelamin <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <select
            id="jenis_kelamin"
            name="jenis_kelamin"
            class="form-control"
            required
            @error('jenis_kelamin') aria-invalid="true" aria-describedby="jk-error" @enderror
        >
            <option value="">Pilih jenis kelamin</option>
            <option value="Laki-laki" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'Laki-laki')>
                Laki-laki
            </option>
            <option value="Perempuan" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === 'Perempuan')>
                Perempuan
            </option>
        </select>
        @error('jenis_kelamin')
            <span id="jk-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="no_telepon" class="form-label">No. Telepon (Opsional)</label>
        <input
            type="tel"
            id="no_telepon"
            name="no_telepon"
            class="form-control"
            value="{{ old('no_telepon', $siswa->no_telepon ?? '') }}"
            placeholder="Contoh: 081234567890"
            autocomplete="tel"
            inputmode="tel"
            @error('no_telepon') aria-invalid="true" aria-describedby="telp-error" @enderror
        >
        @error('no_telepon')
            <span id="telp-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group form-group--full">
        <label for="alamat" class="form-label">
            Alamat <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <textarea
            id="alamat"
            name="alamat"
            class="form-control"
            rows="3"
            placeholder="Alamat tempat tinggal siswa"
            required
            @error('alamat') aria-invalid="true" aria-describedby="alamat-error" @enderror
        >{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
        @error('alamat')
            <span id="alamat-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>
</div>
