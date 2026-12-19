<div class="form-group">
    <label>NIDN</label>
    <input type="text"
           name="nidn"
           class="form-control @error('nidn') is-invalid @enderror"
           value="{{ old('nidn', $dosen->nidn ?? '') }}"
           placeholder="Masukkan NIDN">
    @error('nidn')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Nama Dosen</label>
    <input type="text"
           name="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $dosen->nama ?? '') }}"
           placeholder="Masukkan nama dosen">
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
            @selected(old('jenis_kelamin', $dosen->jenis_kelamin ?? '') == 'Laki-laki')>
            Laki-laki
        </option>
        <option value="Perempuan"
            @selected(old('jenis_kelamin', $dosen->jenis_kelamin ?? '') == 'Perempuan')>
            Perempuan
        </option>
    </select>
    @error('jenis_kelamin')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Email <small class="text-muted">(boleh dikosongkan)</small></label>
    <input type="email"
           name="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $dosen->email ?? '') }}"
           placeholder="nama@email.com">
    @error('email')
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
                @selected(old('prodi', $dosen->prodi ?? '') == $prodi)>
                {{ $prodi }}
            </option>
        @endforeach
    </select>
    @error('prodi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
