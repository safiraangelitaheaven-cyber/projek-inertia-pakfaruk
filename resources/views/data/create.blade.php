<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="rd-page-title">Tambah data</h2>
            <p class="rd-page-subtitle">Isi informasi berikut untuk menyimpan catatan baru.</p>
        </div>
    </x-slot>

    <div class="rd-card rd-card-body rd-form-card">
        @include('data._form')
    </div>
</x-app-layout>
