<x-public-shell title="Laundry antar jemput">
    <div class="wrap">
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-copy">
                <p class="location"><x-icon name="pin" :size="17" /> Buket Rata & sekitarnya</p>
                <h1 id="hero-title">Cucian dijemput,<br><em>pulang rapi.</em></h1>
                <p class="intro">Pilih layanan, tentukan lokasi jemput, dan serahkan urusan cucianmu ke LaundryKita.</p>
                <div class="actions"><a class="btn primary" href="#pesan">Pesan penjemputan <x-icon name="arrow"
                            :size="18" /></a><a class="text-link" href="#layanan">Lihat tarif</a></div>
            </div>
            <figure class="hero-photo"><img src="{{ asset('images/laundry-studio.webp') }}"
                    alt="Ilustrasi kemeja dan handuk yang sudah dilipat" width="1050" height="1312" fetchpriority="high">
            </figure>
        </section>
        <section id="layanan" class="catalog">
            <div class="section-heading">
                <h2>Layanan & tarif</h2><span>Harga per satuan</span>
            </div>
            <div class="service-list">
                @forelse($services as $service)
                    <a class="service-tile" href="#pesan" data-choose-service="{{ $service->id }}">
                        <span class="service-icon"><x-icon :name="$service->icon" :size="28" /></span>
                        <h3>{{ $service->service_name }}</h3>
                        <p><strong>@rupiah($service->price)</strong> / {{ $service->unit }}</p>
                        <span class="service-open"><x-icon name="up-right" :size="16" /></span>
                    </a>
                @empty<p class="empty">Daftar layanan belum tersedia.</p>
                @endforelse
            </div>
        </section>
        <section id="pesan" class="order-grid">
            <div class="order-aside">
                <p class="location"><x-icon name="truck" /> Antar jemput</p>
                <h2>Atur <em>penjemputan.</em></h2>
                <p>Pilih area untuk melihat ongkos jemput. Total tagihan dihitung setelah petugas menimbang atau menghitung
                    cucian.</p>
            </div>
            <div class="order-paper">
                @if (session('order_code'))
                    <div class="receipt-success" role="status"><x-icon name="check" :size="34" />
                        <h3>Permintaan jemput diterima.</h3>
                        <p>Simpan nomor pesanan untuk konfirmasi dengan petugas.</p><strong
                            class="code">{{ session('order_code') }}</strong><a class="text-link"
                            href="{{ route('landing') }}#pesan">Pesan lagi</a>
                    </div>
                @else
                    <x-notice />
                    <form method="post" action="{{ route('order.store') }}#pesan" class="form-stack" data-estimate>@csrf
                        <h3>Detail penjemputan</h3>
                        <div class="form-pair"><label>Nama pemesan<input name="name" value="{{ old('name') }}" required
                                    maxlength="120" autocomplete="name"></label><label>Nomor WhatsApp<input type="tel"
                                    name="phone" value="{{ old('phone') }}" required maxlength="15" placeholder="08…"
                                    autocomplete="tel"></label></div>
                        <label><span id="pickup-service">Layanan</span><select name="service_id" aria-labelledby="pickup-service" required>
                                <option value="">Pilih layanan</option>
                                @foreach ($services as $s)
                                    <option value="{{ $s->id }}" @selected(old('service_id') == $s->id)>{{ $s->service_name }} ·
                                        @rupiah($s->price) / {{ $s->unit }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label><span id="pickup-area">Area jemput</span><select name="location_id" aria-labelledby="pickup-area" required>
                                <option value="">Pilih desa atau area</option>
                                @foreach ($areas->groupBy('district') as $district => $group)
                                    <optgroup label="{{ $district }}">
                                        @foreach ($group as $area)
                                            <option value="{{ $area->id }}" data-fee="{{ $area->price }}"
                                                @selected(old('location_id') == $area->id)>{{ $area->area_name }} · @rupiah($area->price)</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select></label>
                        <label>Alamat lengkap
                            <textarea name="address" required maxlength="500" rows="2" placeholder="Jalan, nomor rumah, dan patokan">{{ old('address') }}</textarea>
                        </label>
                        <div class="total-line"><span>Ongkos jemput</span><strong data-delivery aria-live="polite">Pilih
                                area</strong></div>
                        <button class="btn primary" @disabled($services->isEmpty() || $areas->isEmpty())>Kirim permintaan jemput <x-icon name="arrow"
                                :size="17" /></button>
                    </form>
                @endif
            </div>
        </section>
    </div>
</x-public-shell>
