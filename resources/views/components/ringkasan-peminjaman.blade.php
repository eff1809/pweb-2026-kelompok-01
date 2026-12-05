@props(['ringkasan'])

<section class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
    @foreach ($ringkasan as $item)
        <div class="rounded-md border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">
                {{ $item['label'] }}
            </p>
            <p class="mt-2 text-3xl font-bold {{ $item['warna'] }}">
                {{ $item['nilai'] }}
            </p>
            <p class="mt-1 text-xs text-gray-400">
                {{ $item['ket'] }}
            </p>
        </div>
    @endforeach
</section>
