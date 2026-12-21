<div class="form-group">
    <label>Mahasiswa</label>
    <select name="mahasiswa_id"
            class="form-control @error('mahasiswa_id') is-invalid @enderror">
        <option value="">-- Pilih Mahasiswa --</option>
        @foreach($mahasiswas as $mhs)
            <option value="{{ $mhs->id }}"
                @selected(old('mahasiswa_id', $transaksi->mahasiswa_id ?? '') == $mhs->id)>
                {{ $mhs->nim }} - {{ $mhs->nama }}
            </option>
        @endforeach
    </select>
    @error('mahasiswa_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Mata Kuliah</label>
    <select name="matakuliah_id"
            class="form-control @error('matakuliah_id') is-invalid @enderror">
        <option value="">-- Pilih Mata Kuliah --</option>
        @foreach($matakuliahs as $mk)
            <option value="{{ $mk->id }}"
                @selected(old('matakuliah_id', $transaksi->matakuliah_id ?? '') == $mk->id)>
                {{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)
            </option>
        @endforeach
    </select>
    @error('matakuliah_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Tahun Ajaran</label>
    <input type="text"
           name="tahun_ajaran"
           class="form-control @error('tahun_ajaran') is-invalid @enderror"
           value="{{ old('tahun_ajaran', $transaksi->tahun_ajaran ?? '') }}"
           placeholder="Contoh: 2026/2027">
    @error('tahun_ajaran')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Semester</label>
    <select name="semester"
            class="form-control @error('semester') is-invalid @enderror">
        <option value="">-- Pilih Semester --</option>
        @foreach(['Ganjil', 'Genap'] as $smt)
            <option value="{{ $smt }}"
                @selected(old('semester', $transaksi->semester ?? '') == $smt)>
                {{ $smt }}
            </option>
        @endforeach
    </select>
    @error('semester')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label>Nilai Angka <small class="text-muted">(boleh dikosongkan, nilai huruf dihitung otomatis)</small></label>
    <input type="number"
           name="nilai_angka"
           min="0"
           max="100"
           step="0.01"
           class="form-control @error('nilai_angka') is-invalid @enderror"
           value="{{ old('nilai_angka', $transaksi->nilai_angka ?? '') }}"
           placeholder="0 - 100">
    @error('nilai_angka')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
