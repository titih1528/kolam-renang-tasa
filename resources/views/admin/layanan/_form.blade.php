<div class="row g-3">
    <div class="col-md-8">
        <label for="nama" class="form-label">Nama Layanan <span class="text-danger">*</span></label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $item?->nama) }}"
               class="form-control @error('nama') is-invalid @enderror">
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
        <input type="text" id="kategori" name="kategori" list="daftarKategori" value="{{ old('kategori', $item?->kategori) }}"
               class="form-control @error('kategori') is-invalid @enderror">
        <datalist id="daftarKategori">
            @foreach ($kategoris as $kat)
                <option value="{{ $kat }}">
            @endforeach
        </datalist>
        @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
        <input type="number" id="harga" name="harga" min="0" value="{{ old('harga', $item?->harga ?? 0) }}"
               class="form-control @error('harga') is-invalid @enderror">
        <div class="form-text">Isi 0 untuk layanan gratis / inklusif.</div>
        @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="jam_operasional" class="form-label">Jam Operasional <span class="text-danger">*</span></label>
        <input type="text" id="jam_operasional" name="jam_operasional" value="{{ old('jam_operasional', $item?->jam_operasional) }}" placeholder="Contoh: 00.00 - 00.00"
               class="form-control @error('jam_operasional') is-invalid @enderror">
        @error('jam_operasional') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
        <textarea id="deskripsi" name="deskripsi" rows="4"
                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $item?->deskripsi) }}</textarea>
        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="foto" class="form-label">Foto</label>
        @if ($item?->foto)
            <div class="mb-2"><img src="{{ asset($item->foto) }}" alt="Foto saat ini" style="max-height:140px" class="rounded border"></div>
        @endif
        <input type="file" id="foto" name="foto" accept="image/*" class="form-control @error('foto') is-invalid @enderror">
        <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.{{ $item ? ' Kosongkan jika tidak ingin mengganti foto.' : '' }}</div>
        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary px-4">Simpan</button>
    <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
