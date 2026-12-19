<div class="form-group">
    <label>NIM</label>
    <input type="text"
           name="nim"
           class="form-control @error('nim') is-invalid @enderror"
           value="{{ old('nim', $mahasiswa->nim ?? '') }}"
           placeholder="Masukkan NIM">
    @error('nim')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Nama Mahasiswa</label>
    <input type="text"
           name="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $mahasiswa->nama ?? '') }}"
           placeholder="Masukkan nama mahasiswa">
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Jenis Kelamin</label>
    <select name="jenis_kelamin"
            class="form-control @error('jenis_kelamin') is-invalid @enderror">
        <option value="">-- Pilih Jenis Kelamin --</option>
        <option value="Laki-laki"
            @selected(old('jenis_kelamin', $mahasiswa->jenis_kelamin ?? '') == 'Laki-laki')>
            Laki-laki
        </option>
        <option value="Perempuan"
            @selected(old('jenis_kelamin', $mahasiswa->jenis_kelamin ?? '') == 'Perempuan')>
            Perempuan
        </option>
    </select>
    @error('jenis_kelamin')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Tempat Lahir</label>
    <input type="text"
           name="tempat_lahir"
           class="form-control @error('tempat_lahir') is-invalid @enderror"
           value="{{ old('tempat_lahir', $mahasiswa->tempat_lahir ?? '') }}"
           placeholder="Masukkan tempat lahir">
    @error('tempat_lahir')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Tanggal Lahir</label>
    <input type="date"
           name="tgl_lahir"
           class="form-control @error('tgl_lahir') is-invalid @enderror"
           value="{{ old('tgl_lahir', isset($mahasiswa) ? $mahasiswa->tgl_lahir : '') }}">
    @error('tgl_lahir')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Program Studi</label>
    <select name="prodi"
            class="form-control @error('prodi') is-invalid @enderror">
        <option value="">-- Pilih Program Studi --</option>
        @foreach([
            'Sistem Informasi',
            'Informatika',
            'Bisnis Digital',
            'Desain Komunikasi Visual',
            'Manajemen Ritel',
            'Pendidikan Teknologi Informasi'
        ] as $prodi)
            <option value="{{ $prodi }}"
                @selected(old('prodi', $mahasiswa->prodi ?? '') == $prodi)>
                {{ $prodi }}
            </option>
        @endforeach
    </select>
    @error('prodi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
