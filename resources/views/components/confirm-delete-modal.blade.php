@props([
    'name' => 'confirm-delete',
    'title' => 'Konfirmasi Penghapusan',
    'message' => 'Apakah kamu yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
])

<x-modal :name="$name" focusable>
    <div class="p-6">
        <h2 class="text-base font-semibold text-gray-900">
            {{ $title }}
        </h2>

        <p class="mt-2 text-sm text-gray-600">
            {{ $message }}
        </p>

        <div class="mt-6 flex justify-end gap-3">
            <button type="button" x-on:click="$dispatch('close')"
                    class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Batal
            </button>

            {{ $slot }}
        </div>
    </div>
</x-modal>