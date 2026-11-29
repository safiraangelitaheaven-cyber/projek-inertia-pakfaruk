<x-app-layout>
    <x-slot name="header">
        <div class="rd-inline-between">
            <div>
                <h2 class="rd-page-title">Data Saya</h2>
                <p class="rd-page-subtitle">Atur, perbarui, dan kelola semua catatan Anda.</p>
            </div>
            <a href="{{ route('data.create') }}" class="rd-button rd-button-primary">
                Tambah Data
            </a>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="rd-alert" role="status">{{ session('status') }}</div>
    @endif

    <section class="rd-card">
        @if ($records->isEmpty())
            <div class="rd-empty-state">
                <span class="rd-empty-icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                        <path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Z" stroke="currentColor" stroke-width="1.7"/>
                        <path d="M8 8h8M8 12h8M8 16h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                </span>
                <h3>Belum ada data</h3>
                <p>Tambahkan catatan pertama Anda untuk mulai mengelola informasi.</p>
                <a href="{{ route('data.create') }}" class="rd-button rd-button-primary">Tambah data</a>
            </div>
        @else
            <div class="rd-table-wrap">
                <table class="rd-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($records as $record)
                            <tr>
                                <td>
                                    <a class="rd-record-name" href="{{ route('data.show', $record) }}">{{ $record->name }}</a>
                                </td>
                                <td>{{ $record->description ?: 'Tidak ada deskripsi' }}</td>
                                <td>
                                    <div class="rd-actions">
                                        <a class="rd-action-link rd-action-edit" href="{{ route('data.edit', $record) }}">Edit</a>
                                        <form method="POST" action="{{ route('data.destroy', $record) }}" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rd-action-button rd-action-delete" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($records->hasPages())
                <div class="rd-pagination">{{ $records->links() }}</div>
            @endif
        @endif
    </section>
</x-app-layout>
