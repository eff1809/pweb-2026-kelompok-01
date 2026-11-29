<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Dashboard
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Selamat datang, {{ auth()->user()->name }}.
                Berikut ringkasan peminjaman Anda.
            </p>
        </div>
    </div>
</x-app-layout>
