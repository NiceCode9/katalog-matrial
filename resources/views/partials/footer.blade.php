<footer class="w-full bg-surface-container-lowest text-on-surface">
    <div class="max-w-[1440px] mx-auto px-margin py-space-xl grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-gutter">
        <div class="flex flex-col gap-space-md">
            <div class="flex items-center gap-space-sm">
                <div class="w-3 h-3 bg-primary rounded-sm"></div>
                <span class="font-headline-sm text-headline-sm uppercase tracking-tight text-on-surface font-bold">KaryaMaterial</span>
            </div>
            <p class="font-body-md text-body-md text-on-surface-variant">
                Platform pengadaan dan suplai material konstruksi terpercaya di
                Indonesia. Menyediakan jaminan kepastian pasokan, kepatuhan mutu
                SNI/ISO, serta logistik terintegrasi untuk skala proyek mandiri
                hingga institusional.
            </p>
            <div class="flex flex-wrap gap-space-xs">
                <span class="bg-tertiary-container text-on-tertiary-container font-label-sm text-label-sm px-space-sm py-1 rounded font-bold uppercase tracking-wider">SNI Certified</span>
                <span class="bg-secondary-container text-on-secondary-container font-label-sm text-label-sm px-space-sm py-1 rounded font-bold uppercase tracking-wider">ISO 9001:2015</span>
                <span class="bg-surface-container text-on-surface-variant font-label-sm text-label-sm px-space-sm py-1 rounded font-bold uppercase tracking-wider">LPJK Terdaftar</span>
            </div>
        </div>
        <div class="flex flex-col gap-space-sm">
            <span class="font-headline-sm text-headline-sm text-on-surface font-bold">Kategori Populer</span>
            <ul class="flex flex-col gap-space-xs font-body-md text-body-md text-on-surface-variant">
                <li><a class="hover:text-primary transition-colors" href="{{ route('catalog.index') }}">Semen &amp; Mortar Struktural</a></li>
                <li><a class="hover:text-primary transition-colors" href="{{ route('catalog.index') }}">Besi Beton Ulir &amp; Polos (SNI)</a></li>
                <li><a class="hover:text-primary transition-colors" href="{{ route('catalog.index') }}">Keramik Lantai &amp; Granit Dinding</a></li>
                <li><a class="hover:text-primary transition-colors" href="{{ route('catalog.index') }}">Genteng Metal &amp; Spandek Pasir</a></li>
                <li><a class="hover:text-primary transition-colors" href="{{ route('catalog.index') }}">Cat Eksterior &amp; Pelapis Anti Bocor</a></li>
            </ul>
        </div>
        <div class="flex flex-col gap-space-sm">
            <span class="font-headline-sm text-headline-sm text-on-surface font-bold">Layanan Khusus</span>
            <ul class="flex flex-col gap-space-xs font-body-md text-body-md text-on-surface-variant">
                <li class="hover:text-primary transition-colors cursor-pointer">Simulasi Material Online</li>
                <li class="hover:text-primary transition-colors cursor-pointer">Pengadaan Proyek B2B Enterprise</li>
                <li class="hover:text-primary transition-colors cursor-pointer">Layanan Sewa Truk Tronton &amp; Crane</li>
                <li class="hover:text-primary transition-colors cursor-pointer">Request Penawaran Tender (RFQ)</li>
                <li class="hover:text-primary transition-colors cursor-pointer">Fasilitas Invoice Tempo Kontraktor</li>
            </ul>
        </div>
        <div class="flex flex-col gap-space-sm">
            <span class="font-headline-sm text-headline-sm text-on-surface font-bold">Hubungi Kami &amp; Pusat</span>
            <div class="flex flex-col gap-space-xs font-body-md text-body-md text-on-surface-variant">
                <div>
                    <span class="font-bold text-on-surface block">Kantor Operasional &amp; Hub Logistik:</span>
                    <span>{{ \App\Models\Setting::get('address', 'Kawasan Industri MM2100, Cikarang Barat, Bekasi & Pulogadung, Jakarta Timur') }}</span>
                </div>
                <div>
                    <span class="font-bold text-on-surface block">Kontak Proyek &amp; WhatsApp 24/7:</span>
                    <span>{{ \App\Models\Setting::get('hotline', '0812-8899-5279') }} / {{ \App\Models\Setting::get('email', 'procurement@karyamaterial.test') }}</span>
                </div>
                <div>
                    <span class="font-bold text-on-surface block">Jam Operasional Armada:</span>
                    <span>Senin - Sabtu: 06:00 - 22:00 WIB</span>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-surface-container">
        <div class="max-w-[1440px] mx-auto px-margin py-space-md flex flex-col md:flex-row items-center justify-between gap-space-md text-secondary font-label-sm text-label-sm">
            <span>&copy; {{ date('Y') }} PT Karya Material Perkasa Tbk. Seluruh hak cipta dilindungi.</span>
            <div class="flex flex-wrap items-center gap-space-md">
                <span class="font-bold uppercase text-on-surface">Metode Pembayaran Resmi:</span>
                <span class="bg-surface-container-lowest px-space-sm py-1 rounded text-on-surface font-bold">BCA VA</span>
                <span class="bg-surface-container-lowest px-space-sm py-1 rounded text-on-surface font-bold">MANDIRI</span>
                <span class="bg-surface-container-lowest px-space-sm py-1 rounded text-on-surface font-bold">BRI</span>
                <span class="bg-surface-container-lowest px-space-sm py-1 rounded text-on-surface font-bold">BNI</span>
                <span class="bg-surface-container-lowest px-space-sm py-1 rounded text-primary font-bold">TEMPO B2B</span>
            </div>
        </div>
    </div>
</footer>
