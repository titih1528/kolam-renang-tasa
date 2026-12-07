<div class="row g-3">
    <div class="col-md-8">
        <label for="judul" class="form-label">Judul <span class="text-danger">*</span></label>
        <input type="text" id="judul" name="judul" value="{{ old('judul', $item?->judul) }}"
               class="form-control @error('judul') is-invalid @enderror">
        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="penulis" class="form-label">Penulis <span class="text-danger">*</span></label>
        <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $item?->penulis) }}" placeholder="Contoh: Admin TASA"
               class="form-control @error('penulis') is-invalid @enderror">
        @error('penulis') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="isi" class="form-label">Isi Artikel <span class="text-danger">*</span></label>
        <textarea id="isi" name="isi" rows="8"
                  class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $item?->isi) }}</textarea>
        @error('isi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="gambar" class="form-label">Gambar</label>
        @if ($item?->gambar)
            <div class="mb-2"><img src="{{ asset($item->gambar) }}" alt="Gambar saat ini" style="max-height:140px" class="rounded border"></div>
        @endif
        <input type="file" id="gambar" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
        <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.{{ $item ? ' Kosongkan jika tidak ingin mengganti gambar.' : '' }}</div>
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary px-4">Simpan</button>
    <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
