@if (session('success'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-transition
        class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700"
        role="alert"
    >
        <div class="flex items-center justify-between gap-3">
            <p>{{ session('success') }}</p>

            <button
                type="button"
                @click="show = false"
                class="font-semibold hover:text-green-900"
                aria-label="Tutup notifikasi"
            >
                &times;
            </button>
        </div>
    </div>
@endif

@if (session('error'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-transition
        class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700"
        role="alert"
    >
        <div class="flex items-center justify-between gap-3">
            <p>{{ session('error') }}</p>

            <button
                type="button"
                @click="show = false"
                class="font-semibold hover:text-red-900"
                aria-label="Tutup notifikasi"
            >
                &times;
            </button>
        </div>
    </div>
@endif