@php
    $map = [
        'Critical' => 'danger', 'High' => 'warning', 'Medium' => 'info', 'Low' => 'secondary', 'Not rated' => 'light',
        'RISK CLOSED' => 'success', 'RISK CANCELED' => 'secondary', 'NEW REGISTERED' => 'primary',
        'RCA PROCESS' => 'info', 'CA/PA EXECUTION' => 'warning', 'MONITORING RESULT' => 'dark',
        'Open' => 'primary', 'In Progress' => 'warning', 'Closed' => 'success', 'in' => 'success', 'out' => 'danger',
    ];
@endphp
<span class="badge text-bg-{{ $map[$value] ?? 'secondary' }}">{{ $value }}</span>
