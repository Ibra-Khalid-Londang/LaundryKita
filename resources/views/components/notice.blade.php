@if (session('success'))
    <p class="notice" role="status">
        {{ session('success') }}</p>
@endif
@if ($errors->any())
    <div class="notice error" role="alert"><strong>Periksa kembali isian berikut.</strong>
        <ul>
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif
