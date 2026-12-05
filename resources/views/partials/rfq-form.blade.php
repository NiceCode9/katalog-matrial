<form class="space-y-space-md" action="{{ route('rfq.store') }}" method="POST" enctype="multipart/form-data" id="rfq-form">
@csrf
<input type="hidden" name="type" value="{{ request('type', 'rfq') }}">
<input type="hidden" name="source" value="{{ request('source', 'rfq') }}">
<input type="hidden" name="mode" value="{{ request('mode') }}">
<input type="hidden" name="submission_token" value="{{ (string) \Illuminate\Support\Str::uuid() }}">
<input class="hidden" type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true">

<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1" for="company_name">Nama Perusahaan / PT / CV</label>
<input class="w-full h-11 px-3 bg-surface-container-low rounded border-none text-on-surface placeholder:text-secondary font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary" id="company_name" name="company_name" value="{{ old('company_name') }}" placeholder="Contoh: PT Bangun Mandiri Jaya" type="text">
@error('company_name') <p class="text-error font-body-sm mt-1">{{ $message }}</p> @enderror
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1" for="pic_name">Nama Penanggung Jawab / PIC <span class="text-error">*</span></label>
<input class="w-full h-11 px-3 bg-surface-container-low rounded border-none text-on-surface placeholder:text-secondary font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary" id="pic_name" name="pic_name" value="{{ old('pic_name') }}" placeholder="Contoh: Ir. Hendra Saputra" required type="text">
@error('pic_name') <p class="text-error font-body-sm mt-1">{{ $message }}</p> @enderror
</div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1" for="phone">Nomor WhatsApp Aktif <span class="text-error">*</span></label>
<div class="flex">
<span class="inline-flex items-center px-3 bg-surface-container text-secondary font-label-md text-label-md rounded-l">+62</span>
<input class="w-full h-11 px-3 bg-surface-container-low rounded-r border-none text-on-surface placeholder:text-secondary font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary" id="phone" name="phone" value="{{ old('phone') }}" placeholder="812-3456-7890" required type="tel">
</div>
@error('phone') <p class="text-error font-body-sm mt-1">{{ $message }}</p> @enderror
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1" for="email">Email Resmi Perusahaan <span class="text-error">*</span></label>
<input class="w-full h-11 px-3 bg-surface-container-low rounded border-none text-on-surface placeholder:text-secondary font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary" id="email" name="email" value="{{ old('email') }}" placeholder="procurement@perusahaan.co.id" required type="email">
@error('email') <p class="text-error font-body-sm mt-1">{{ $message }}</p> @enderror
</div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1" for="project_name">Nama &amp; Lokasi Proyek</label>
<input class="w-full h-11 px-3 bg-surface-container-low rounded border-none text-on-surface placeholder:text-secondary font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary" id="project_name" name="project_name" value="{{ old('project_name') }}" placeholder="Contoh: Gedung Ruko 4 Lantai, Serpong" type="text">
@error('project_name') <p class="text-error font-body-sm mt-1">{{ $message }}</p> @enderror
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1" for="project_value_range">Estimasi Nilai Pengadaan Material</label>
<select class="w-full h-11 px-3 bg-surface-container-low rounded border-none text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary" id="project_value_range" name="project_value_range">
<option value="">Pilih rentang</option>
<option value="<100jt" @selected(old('project_value_range') === '<100jt')>&lt; Rp 100 Juta</option>
<option value="100-500jt" @selected(old('project_value_range') === '100-500jt')>Rp 100 Juta - Rp 500 Juta</option>
<option value="500jt-2m" @selected(old('project_value_range') === '500jt-2m')>Rp 500 Juta - Rp 2 Miliar</option>
<option value=">2m" @selected(old('project_value_range') === '>2m')>&gt; Rp 2 Miliar (Enterprise Scale)</option>
</select>
@error('project_value_range') <p class="text-error font-body-sm mt-1">{{ $message }}</p> @enderror
</div>
</div>

<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1">Kebutuhan Fasilitas Pembayaran</label>
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-xs">
@foreach (['cash' => 'Cash / CBD (Diskon+)', 'top14' => 'Tempo TOP 14 Hari', 'top30' => 'Tempo TOP 30 Hari', 'top60' => 'Tempo TOP 60 Hari'] as $value => $label)
<label class="flex items-center gap-space-xs p-space-xs bg-surface-container-low rounded cursor-pointer hover:bg-surface-container">
<input class="text-primary focus:ring-0" name="payment_pref" type="radio" value="{{ $value }}" @checked(old('payment_pref', 'top30') === $value)>
<span class="font-body-sm text-body-sm font-bold">{{ $label }}</span>
</label>
@endforeach
</div>
@error('payment_pref') <p class="text-error font-body-sm mt-1">{{ $message }}</p> @enderror
</div>

<div x-data="{ fileName: '' }">
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1" for="boq">Lampiran Dokumen BoQ / RAB / Daftar Kebutuhan</label>
<label class="border-2 border-dashed border-secondary/30 hover:border-primary bg-surface-container-low p-space-md rounded text-center cursor-pointer transition-colors block" for="boq">
<input accept=".pdf,.xlsx,.xls,.doc,.docx,.dwg" class="hidden" id="boq" name="boq" type="file" @change="fileName = $event.target.files[0]?.name ?? ''">
<span class="material-symbols-outlined text-4xl text-primary mx-auto mb-1">upload_file</span>
<span class="font-label-md text-label-md text-on-surface font-bold block" x-text="fileName || 'Klik atau Tarik File BoQ / RAB ke Sini'"></span>
<span class="font-body-sm text-body-sm text-secondary">Mendukung format: PDF, Excel, Word, DWG hingga maks. 25 MB</span>
</label>
@error('boq') <p class="text-error font-body-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1" for="message">Catatan Tambahan Spesifikasi / Merek Tertentu</label>
<textarea class="w-full p-3 bg-surface-container-low rounded border-none text-on-surface placeholder:text-secondary font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary" id="message" name="message" placeholder="Tuliskan jika memerlukan uji lab khusus, merek tertentu (misal: Semen Gresik, Krakatau Steel), atau milestone jadwal drop lapangan..." rows="2">{{ old('message') }}</textarea>
@error('message') <p class="text-error font-body-sm mt-1">{{ $message }}</p> @enderror
</div>

<div class="flex flex-col sm:flex-row items-center justify-between gap-space-md pt-space-xs">
<label class="flex items-center gap-2 cursor-pointer">
<input class="w-4 h-4 text-primary rounded border-none focus:ring-0" name="consent" value="1" @checked(old('consent')) required type="checkbox">
<span class="font-body-sm text-body-sm text-on-surface-variant">Saya menyetujui data diverifikasi untuk penawaran &amp; fasilitas B2B.</span>
</label>
<button class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs bg-primary hover:bg-primary-container text-on-primary font-label-lg text-label-lg px-space-xl py-3 rounded transition-colors shadow-sm" type="submit">
<span class="material-symbols-outlined text-lg">send</span>
<span>Kirim Permintaan Penawaran Resmi</span>
</button>
</div>
@error('consent') <p class="text-error font-body-sm">{{ $message }}</p> @enderror
</form>
