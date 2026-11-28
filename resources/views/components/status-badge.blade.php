@props(['status'])

@php
    $map = [
        'active' => 'badge-success',
        'inactive' => 'badge-muted',
        'graduated' => 'badge-info',
        'pending' => 'badge-warning',
        'partial' => 'badge-info',
        'paid' => 'badge-success',
        'overdue' => 'badge-danger',
        'present' => 'badge-success',
        'absent' => 'badge-danger',
        'late' => 'badge-warning',
        'excused' => 'badge-info',
        'midterm' => 'badge-info',
        'final' => 'badge-danger',
        'quiz' => 'badge-warning',
        'assignment' => 'badge-muted',
    ];
@endphp

<span {{ $attributes->merge(['class' => $map[$status] ?? 'badge-muted']) }}>{{ str_replace('_', ' ', $status) }}</span>
