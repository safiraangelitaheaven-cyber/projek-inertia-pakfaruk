<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="rd-page-title">Edit data</h2>
            <p class="rd-page-subtitle">Perbarui informasi catatan Anda di bawah ini.</p>
        </div>
    </x-slot>

    <div class="rd-card rd-card-body rd-form-card">
        @include('data._form')
    </div>
</x-app-layout>
