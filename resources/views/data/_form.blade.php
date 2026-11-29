<form method="POST" action="{{ $data->exists ? route('data.update', $data) : route('data.store') }}" class="rd-form">
    @csrf
    @if ($data->exists)
        @method('PUT')
    @endif

    <div>
        <label for="name">Nama data</label>
        <input class="rd-input" id="name" name="name" type="text" value="{{ old('name', $data->name) }}" placeholder="Contoh: Laporan bulanan" required maxlength="255">
        @error('name')
            <p class="rd-input-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description">Deskripsi <span class="rd-optional">(opsional)</span></label>
        <textarea class="rd-input" id="description" name="description" rows="5" placeholder="Tambahkan keterangan agar data lebih mudah dipahami">{{ old('description', $data->description) }}</textarea>
        @error('description')
            <p class="rd-input-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="rd-inline-between">
        <div class="flex items-center gap-3">
            <button type="submit" class="rd-button rd-button-primary">
                Simpan
            </button>
            <a href="{{ route('data.index') }}" class="auth-link">Batal</a>
        </div>
    </div>
</form>
