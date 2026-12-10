@props(['href' => null])
<a class="brand" href="{{ $href ?? route('landing') }}" aria-label="LaundryKita, beranda"><span class="brandmark"><x-icon
            name="wave" :size="24" /></span><span>Laundry<span class="brand-light">Kita</span></span></a>
