<div class="form-grid">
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
            placeholder="Contoh: XI D atau XI PPLG 1"
            required
            @error('kelas') aria-invalid="true" aria-describedby="kelas-error" @enderror
        >
        @error('kelas')
            <span id="kelas-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="jurusan" class="form-label">
            Jurusan <span class="required-mark" aria-hidden="true">*</span>
        </label>
        <input
            type="text"
            id="jurusan"
            name="jurusan"
            list="daftar-jurusan-saran"
            class="form-control"
            value="{{ old('jurusan', $siswa->jurusan ?? '') }}"
            placeholder="Contoh: PPLG"
            required
            @error('jurusan') aria-invalid="true" aria-describedby="jurusan-error" @enderror
        >
        <datalist id="daftar-jurusan-saran">
            <option value="PPLG"></option>
            <option value="TJKT"></option>
            <option value="DKV"></option>
            <option value="AKL"></option>
            <option value="MPLB"></option>
        </datalist>
        @error('jurusan')
            <span id="jurusan-error" class="form-error">{{ $message }}</span>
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

    <div class="form-group form-group--full">
        <label for="no_hp" class="form-label">No. HP Siswa / Orang Tua (Opsional)</label>
        <input
            type="tel"
            id="no_hp"
            name="no_hp"
            class="form-control"
            value="{{ old('no_hp', $siswa->no_hp ?? '') }}"
            placeholder="Contoh: 081234567890"
            autocomplete="tel"
            inputmode="tel"
            @error('no_hp') aria-invalid="true" aria-describedby="no_hp-error" @enderror
        >
        @error('no_hp')
            <span id="no_hp-error" class="form-error">{{ $message }}</span>
        @enderror
    </div>
</div>
