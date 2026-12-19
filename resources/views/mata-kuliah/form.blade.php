<div class="form-group">
    <label>Kode Mata Kuliah</label>
    <input type="text"
           name="kode_mk"
           class="form-control @error('kode_mk') is-invalid @enderror"
           value="{{ old('kode_mk', $mataKuliah->kode_mk ?? '') }}"
           placeholder="Contoh: SI201">
    @error('kode_mk')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Nama Mata Kuliah</label>
    <input type="text"
           name="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $mataKuliah->nama ?? '') }}"
           placeholder="Masukkan nama mata kuliah">
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>SKS</label>
    <input type="number"
           name="sks"
           min="1"
           max="6"
           class="form-control @error('sks') is-invalid @enderror"
           value="{{ old('sks', $mataKuliah->sks ?? '') }}"
           placeholder="1 - 6">
    @error('sks')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Semester</label>
    <select name="semester"
            class="form-control @error('semester') is-invalid @enderror">
        <option value="">-- Pilih Semester --</option>
        @foreach(range(1, 8) as $smt)
            <option value="{{ $smt }}"
                @selected(old('semester', $mataKuliah->semester ?? '') == $smt)>
                Semester {{ $smt }}
            </option>
        @endforeach
    </select>
    @error('semester')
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
                @selected(old('prodi', $mataKuliah->prodi ?? '') == $prodi)>
                {{ $prodi }}
            </option>
        @endforeach
    </select>
    @error('prodi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
