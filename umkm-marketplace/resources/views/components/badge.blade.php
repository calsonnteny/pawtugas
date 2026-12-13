@props(['status', 'type' => 'order'])

@php
    $maps = [
        'order' => \App\Models\Order::STATUSES,
        'payment' => \App\Models\Order::PAYMENT_STATUSES,
    ];

    $map = $maps[$type] ?? $maps['order'];
    $label = $map[$status] ?? $status;

    $classes = match ($status) {
        'pending' => 'bg-amber-100 text-amber-800',
        'processing' => 'bg-blue-100 text-blue-800',
        'shipped' => 'bg-purple-100 text-purple-800',
        'completed' => 'bg-green-100 text-green-800',
        'cancelled' => 'bg-red-100 text-red-800',
        'paid' => 'bg-green-100 text-green-800',
        'unpaid' => 'bg-amber-100 text-amber-800',
        'refunded' => 'bg-red-100 text-red-800',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium {{ $classes }}">{{ $label }}</span>
