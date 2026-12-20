<div class="form-group">
    <label>Program Studi</label>
    <select name="prodi_id"
            class="form-control @error('prodi_id') is-invalid @enderror">
        <option value="">-- Pilih Prodi --</option>
        @foreach($prodis as $prodi)
            <option value="{{ $prodi->id }}"
                @selected(old('prodi_id', $matakuliah->prodi_id ?? '') == $prodi->id)>
                {{ $prodi->nama_prodi }}
            </option>
        @endforeach
    </select>
    @error('prodi_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Dosen Pengampu</label>
    <select name="dosen_id"
            class="form-control @error('dosen_id') is-invalid @enderror">
        <option value="">-- Pilih Dosen --</option>
        @foreach($dosens as $dosen)
            <option value="{{ $dosen->id }}"
                @selected(old('dosen_id', $matakuliah->dosen_id ?? '') == $dosen->id)>
                {{ $dosen->nama_dosen }}
            </option>
        @endforeach
    </select>
    @error('dosen_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Kode Mata Kuliah</label>
    <input type="text"
           name="kode_mk"
           class="form-control @error('kode_mk') is-invalid @enderror"
           value="{{ old('kode_mk', $matakuliah->kode_mk ?? '') }}"
           placeholder="Contoh: SI201">
    @error('kode_mk')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Nama Mata Kuliah</label>
    <input type="text"
           name="nama_mk"
           class="form-control @error('nama_mk') is-invalid @enderror"
           value="{{ old('nama_mk', $matakuliah->nama_mk ?? '') }}"
           placeholder="Masukkan nama mata kuliah">
    @error('nama_mk')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Jumlah SKS</label>
    <input type="number"
           name="sks"
           min="1"
           max="6"
           class="form-control @error('sks') is-invalid @enderror"
           value="{{ old('sks', $matakuliah->sks ?? '') }}"
           placeholder="1 - 6">
    @error('sks')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Semester</label>
    <input type="number"
           name="semester"
           min="1"
           max="14"
           class="form-control @error('semester') is-invalid @enderror"
           value="{{ old('semester', $matakuliah->semester ?? '') }}"
           placeholder="1 - 14">
    @error('semester')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
