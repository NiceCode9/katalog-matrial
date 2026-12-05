<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        <x-filament::section heading="Identitas & Kontak">
            <div class="grid gap-4 md:grid-cols-2">
                <label class="flex flex-col gap-1 text-sm font-medium">
                    Nama Situs
                    <x-filament::input.wrapper>
                        <x-filament::input type="text" wire:model="data.site_name" />
                    </x-filament::input.wrapper>
                </label>
                <label class="flex flex-col gap-1 text-sm font-medium">
                    Tagline
                    <x-filament::input.wrapper>
                        <x-filament::input type="text" wire:model="data.site_tagline" />
                    </x-filament::input.wrapper>
                </label>
                <label class="flex flex-col gap-1 text-sm font-medium">
                    Hotline
                    <x-filament::input.wrapper>
                        <x-filament::input type="text" wire:model="data.hotline" />
                    </x-filament::input.wrapper>
                </label>
                <label class="flex flex-col gap-1 text-sm font-medium">
                    WhatsApp (format 62...)
                    <x-filament::input.wrapper>
                        <x-filament::input type="text" wire:model="data.whatsapp" />
                    </x-filament::input.wrapper>
                </label>
                <label class="flex flex-col gap-1 text-sm font-medium">
                    Email
                    <x-filament::input.wrapper>
                        <x-filament::input type="email" wire:model="data.email" />
                    </x-filament::input.wrapper>
                </label>
                <label class="flex flex-col gap-1 text-sm font-medium">
                    Email Tujuan RFQ
                    <x-filament::input.wrapper>
                        <x-filament::input type="email" wire:model="data.rfq_email" />
                    </x-filament::input.wrapper>
                </label>
                <label class="flex flex-col gap-1 text-sm font-medium md:col-span-2">
                    Alamat
                    <x-filament::input.wrapper>
                        <x-filament::input type="text" wire:model="data.address" />
                    </x-filament::input.wrapper>
                </label>
            </div>
        </x-filament::section>

        <x-filament::section heading="Hero Beranda">
            <div class="grid gap-4 md:grid-cols-2">
                <label class="flex flex-col gap-1 text-sm font-medium">
                    Badge Hero
                    <x-filament::input.wrapper>
                        <x-filament::input type="text" wire:model="data.hero_badge" />
                    </x-filament::input.wrapper>
                </label>
                <label class="flex flex-col gap-1 text-sm font-medium">
                    Label CTA Hero
                    <x-filament::input.wrapper>
                        <x-filament::input type="text" wire:model="data.hero_cta_label" />
                    </x-filament::input.wrapper>
                </label>
                <label class="flex flex-col gap-1 text-sm font-medium">
                    Judul Hero
                    <x-filament::input.wrapper>
                        <x-filament::input type="text" wire:model="data.hero_title" />
                    </x-filament::input.wrapper>
                </label>
                <label class="flex flex-col gap-1 text-sm font-medium">
                    Judul Hero (aksen warna)
                    <x-filament::input.wrapper>
                        <x-filament::input type="text" wire:model="data.hero_title_accent" />
                    </x-filament::input.wrapper>
                </label>
                <label class="flex flex-col gap-1 text-sm font-medium md:col-span-2">
                    Subjudul Hero
                    <x-filament::input.wrapper>
                        <x-filament::input type="text" wire:model="data.hero_subtitle" />
                    </x-filament::input.wrapper>
                </label>
                <label class="flex flex-col gap-1 text-sm font-medium md:col-span-2">
                    Judul Banner Katalog
                    <x-filament::input.wrapper>
                        <x-filament::input type="text" wire:model="data.catalog_banner_title" />
                    </x-filament::input.wrapper>
                </label>
            </div>
        </x-filament::section>

        <x-filament::section heading="Harga & Pajak">
            <div class="grid gap-4 md:grid-cols-2">
                <label class="flex flex-col gap-1 text-sm font-medium">
                    PPN (%)
                    <x-filament::input.wrapper>
                        <x-filament::input type="number" step="0.01" wire:model="data.ppn_percent" />
                    </x-filament::input.wrapper>
                </label>
                <label class="flex flex-col gap-1 text-sm font-medium">
                    Diskon Bundling (%)
                    <x-filament::input.wrapper>
                        <x-filament::input type="number" step="0.01" wire:model="data.bundle_discount_percent" />
                    </x-filament::input.wrapper>
                </label>
            </div>
        </x-filament::section>

        <x-filament::button type="submit">
            Simpan Pengaturan
        </x-filament::button>
    </form>
</x-filament-panels::page>
