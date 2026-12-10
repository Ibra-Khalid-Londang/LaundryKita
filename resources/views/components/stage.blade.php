@props(['value'])
<span class="stage stage-{{ $value }}"><i></i>{{ \App\Models\Transaction::STAGES[$value] ?? $value }}</span>
