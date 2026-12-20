<div class="form-group">
    <label>Nama Program Studi</label>
    <input type="text"
           name="nama_prodi"
           class="form-control @error('nama_prodi') is-invalid @enderror"
           value="{{ old('nama_prodi', $prodi->nama_prodi ?? '') }}"
           placeholder="Contoh: Sistem Informasi">
    @error('nama_prodi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
