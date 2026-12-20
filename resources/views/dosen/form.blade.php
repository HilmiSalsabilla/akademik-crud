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
           name="nama_dosen"
           class="form-control @error('nama_dosen') is-invalid @enderror"
           value="{{ old('nama_dosen', $dosen->nama_dosen ?? '') }}"
           placeholder="Masukkan nama dosen">
    @error('nama_dosen')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
