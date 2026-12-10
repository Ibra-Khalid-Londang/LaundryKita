@props(['title', 'subtitle' => null])
<div class="page-title">
    <div>
        <h1>{{ $title }}</h1>
        @if ($subtitle)
            <p>{{ $subtitle }}</p>
        @endif
    </div>
    <div class="actions">{{ $slot }}</div>
</div>
