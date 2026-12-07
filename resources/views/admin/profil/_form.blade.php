<div class="row g-3">
    <div class="col-md-6">
        <label for="nama_perusahaan" class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
        <input type="text" id="nama_perusahaan" name="nama_perusahaan" value="{{ old('nama_perusahaan', $item?->nama_perusahaan) }}"
               class="form-control @error('nama_perusahaan') is-invalid @enderror">
        @error('nama_perusahaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="tagline" class="form-label">Tagline</label>
        <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $item?->tagline) }}"
               class="form-control @error('tagline') is-invalid @enderror">
        @error('tagline') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi / Sejarah <span class="text-danger">*</span></label>
        <textarea id="deskripsi" name="deskripsi" rows="5"
                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $item?->deskripsi) }}</textarea>
        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="visi" class="form-label">Visi</label>
        <textarea id="visi" name="visi" rows="3" class="form-control @error('visi') is-invalid @enderror">{{ old('visi', $item?->visi) }}</textarea>
        @error('visi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="misi" class="form-label">Misi <small class="text-muted">(satu poin per baris)</small></label>
        <textarea id="misi" name="misi" rows="3" class="form-control @error('misi') is-invalid @enderror">{{ old('misi', $item?->misi) }}</textarea>
        @error('misi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
        <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $item?->alamat) }}"
               class="form-control @error('alamat') is-invalid @enderror">
        @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="telepon" class="form-label">Telepon / WhatsApp <span class="text-danger">*</span></label>
        <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $item?->telepon) }}"
               class="form-control @error('telepon') is-invalid @enderror">
        @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="email" class="form-label">Email</label>
        <input type="text" id="email" name="email" value="{{ old('email', $item?->email) }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="instagram" class="form-label">Instagram</label>
        <input type="text" id="instagram" name="instagram" value="{{ old('instagram', $item?->instagram) }}"
               class="form-control @error('instagram') is-invalid @enderror">
        @error('instagram') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="jam_operasional" class="form-label">Jam Operasional <span class="text-danger">*</span></label>
        <input type="text" id="jam_operasional" name="jam_operasional" value="{{ old('jam_operasional', $item?->jam_operasional) }}"
               class="form-control @error('jam_operasional') is-invalid @enderror">
        @error('jam_operasional') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="logo" class="form-label">Logo</label>
        @if ($item?->logo)
            <div class="mb-2"><img src="{{ asset($item->logo) }}" alt="Logo saat ini" style="max-height:70px" class="rounded border bg-white p-1"></div>
        @endif
        <input type="file" id="logo" name="logo" accept="image/*" class="form-control @error('logo') is-invalid @enderror">
        <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 10 MB.{{ $item ? ' Kosongkan jika tidak ingin mengganti logo.' : '' }}</div>
        @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary px-4">Simpan</button>
    <a href="{{ route('admin.profil.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
