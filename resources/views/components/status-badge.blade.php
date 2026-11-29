@props(['status'])

@php
    $daftar = [
        'diajukan'     => ['label' => 'Diajukan',     'class' => 'bg-amber-50 text-amber-700 ring-amber-600/20'],
        'disetujui'    => ['label' => 'Disetujui',    'class' => 'bg-green-50 text-green-700 ring-green-600/20'],
        'ditolak'      => ['label' => 'Ditolak',      'class' => 'bg-red-50 text-red-700 ring-red-600/20'],
        'dipinjam'     => ['label' => 'Dipinjam',     'class' => 'bg-blue-50 text-blue-700 ring-blue-600/20'],
        'dikembalikan' => ['label' => 'Dikembalikan', 'class' => 'bg-gray-100 text-gray-700 ring-gray-500/20'],
        'dibatalkan'   => ['label' => 'Dibatalkan',   'class' => 'bg-gray-100 text-gray-500 ring-gray-400/20'],
    ];

    $item = $daftar[$status] ?? [
        'label' => ucfirst((string) $status),
        'class' => 'bg-gray-100 text-gray-700 ring-gray-500/20',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded px-2 py-0.5 text-xs font-medium ring-1 ring-inset '.$item['class']]) }}>
    {{ $item['label'] }}
</span>