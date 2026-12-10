@props(['title' => 'Loket'])
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? 'LaundryKita' }} · LaundryKita</title>
<link rel="icon" href="{{ asset('images/mark.svg') }}" type="image/svg+xml">
<script>
    try {
        document.documentElement.dataset.theme = localStorage.getItem('laundry-theme') || 'light'
    } catch {}
</script>
@vite(['resources/css/app.css', 'resources/js/app.js'])
