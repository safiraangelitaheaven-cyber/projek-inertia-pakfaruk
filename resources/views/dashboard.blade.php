<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="rd-page-title">Ringkasan</h2>
            <p class="rd-page-subtitle">Selamat datang kembali di RuangData.</p>
        </div>
    </x-slot>

    <div class="rd-dashboard-grid">
        <section class="rd-card rd-welcome-card">
            <h3>Halo, {{ Auth::user()->name }}</h3>
            <p>Semua catatan Anda tersimpan rapi di satu tempat. Tambahkan data baru, perbarui informasi, atau hapus catatan yang sudah tidak diperlukan.</p>
            <a href="{{ route('data.create') }}" class="rd-button">
                Tambah data
                <span aria-hidden="true">→</span>
            </a>
        </section>

        <section class="rd-card rd-summary-card" aria-label="Ringkasan jumlah data">
            <span class="rd-summary-label">Total data Anda</span>
            <strong class="rd-summary-value">{{ number_format($recordCount, 0, ',', '.') }}</strong>
            <span class="rd-summary-note">Catatan tersimpan</span>
            <a href="{{ route('data.index') }}" class="auth-link rd-summary-link">Lihat semua data →</a>
        </section>

        <section class="rd-card rd-card-body rd-full-span">
            <div class="rd-inline-between">
                <div>
                    <h3 class="rd-section-title">Kelola data dengan mudah</h3>
                    <p class="rd-page-subtitle">Setiap catatan hanya dapat dilihat dan dikelola oleh akun Anda.</p>
                </div>
                <a href="{{ route('data.index') }}" class="rd-button rd-button-secondary">Buka data saya</a>
            </div>
        </section>
    </div>
</x-app-layout>
