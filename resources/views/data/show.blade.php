<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="auth-eyebrow">Detail catatan</p>
            <h2 class="rd-page-title">{{ $data->name }}</h2>
        </div>
    </x-slot>

    <article class="rd-card rd-card-body rd-form-card">
        <h3 class="rd-section-title">Deskripsi</h3>
        <p class="rd-detail-description">{{ $data->description ?: 'Tidak ada deskripsi untuk catatan ini.' }}</p>
        <div class="rd-inline-between rd-detail-actions">
            <a href="{{ route('data.index') }}" class="auth-link">← Kembali ke daftar</a>
            <div class="rd-actions">
                <a href="{{ route('data.edit', $data) }}" class="rd-button rd-button-primary">Edit data</a>
                <form method="POST" action="{{ route('data.destroy', $data) }}" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="rd-action-button rd-action-delete" type="submit">Hapus</button>
                </form>
            </div>
        </div>
    </article>
</x-app-layout>
