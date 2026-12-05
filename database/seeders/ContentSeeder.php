<?php

namespace Database\Seeders;

use App\Models\CompanyCertification;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\Project;
use App\Models\Setting;
use App\Models\SiteStat;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'KaryaMaterial',
            'site_tagline' => 'Distributor Konstruksi',
            'hotline' => '0812-8899-KARYA',
            'whatsapp' => '6281288990000',
            'email' => 'procurement@karyamaterial.test',
            'address' => 'Kawasan Industri MM2100, Cikarang Barat, Bekasi & Pulogadung, Jakarta Timur',
            'hero_badge' => 'Supplier Resmi Tangan Pertama • Standar SNI & ISO',
            'hero_title' => 'Pengadaan Bahan Bangunan Terlengkap, Tepat Waktu,',
            'hero_title_accent' => 'Langsung ke Lokasi Proyek.',
            'hero_subtitle' => 'Dapatkan kepastian harga pabrik untuk semen, besi beton, baja ringan, keramik, hingga finishing cat dengan garansi armada logistik terjadwal dan kemudahan fasilitas invoice tempo kontraktor.',
            'hero_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAVmICVUxuHfr4iVXXnlEp4f41ZIcS_jRf_fN36eN66VTkeLNdB-WSkB_Cu6O9nReIDbfwgXO-wZMkhBc7oiMfbHDxQhooTrdVKalkbLkvz2niu3lxkLj2FOXjdogOnao992K0Ksr78ou0EZFAYSL6aKDFKruDPO51TcXNc-DcAx-0rW8wfcjqgMVyCDM8lYbB9as4rfAp052RLwpJj8ovDI1wz4-K2lSzifUfRfs3oSrQsUogoekC6',
            'hero_cta_label' => 'Mulai Simulasi Kebutuhan',
            'hero_cta_url' => '#kalkulator-cepat',
            'catalog_banner_title' => 'Pasokan Besi Beton & Semen Struktural Termurah',
            'catalog_banner_subtitle' => 'Stok terjamin 100% toleransi presisi SNI 2052:2017 lengkap dengan sertifikat uji tarik pabrik & pengiriman armada tronton langsung ke site.',
            'catalog_banner_image' => null,
            'calculator_disclaimer' => 'Hasil kalkulator adalah estimasi. Harga final, ongkos kirim, termin, dan PPN ditetapkan dalam penawaran resmi sales.',
            'rfq_email' => 'rfq@karyamaterial.test',
            'ppn_percent' => 11,
            'bundle_discount_percent' => 5,
        ];

        foreach ($settings as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

        foreach ([
            ['500+', 'Kontraktor Rekanan', null],
            ['12.000+', 'Ton Material Terkirim', null],
            ['100%', 'Produk SNI Terverifikasi', 'tertiary'],
            ['24 Jam', 'Siap Kirim Jabodetabek', 'primary'],
        ] as $index => [$value, $label, $tone]) {
            SiteStat::query()->updateOrCreate(['section' => 'hero', 'label' => $label], [
                'value' => $value,
                'tone' => $tone,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }

        foreach ([
            ['rv_hookup', 'Armada Lengkap Sendiri', 'Tersedia armada Pick-up, Colt Diesel Double (CDD), Dump Truck, hingga Tronton Crane untuk un-loading material berat langsung di titik proyek.'],
            ['factory', 'Harga Pabrik Tanpa Calo', 'Kontrak langsung dengan pabrikan semen, pabrik peleburan baja, dan produsen keramik terkemuka. Harga transparan dan bersaing untuk tender.'],
            ['verified_user', 'Sertifikasi & Uji Tarik', 'Seluruh baja tulangan dilengkapi Mill Certificate resmi pabrik dan lolos uji bending/tarik laboratorium independen sesuai standar SNI.'],
            ['credit_score', 'Fasilitas TOP Tempo B2B', 'Kemudahan pembayaran bertahap (Term of Payment 14 hingga 45 hari kalender) untuk kontraktor bersertifikat dengan legalitas lengkap.'],
        ] as $index => [$icon, $title, $description]) {
            Feature::query()->updateOrCreate(['section' => 'home_value', 'title' => $title], [
                'icon' => $icon,
                'description' => $description,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }

        foreach ([
            ['handshake', 'Termin Pembayaran Fleksibel', 'Pengajuan tempo 14-60 hari untuk kontraktor dengan legalitas dan rekam jejak proyek.'],
            ['request_quote', 'Konsultasi Quantity Surveyor', 'Tim estimator membantu konversi gambar kerja dan BoQ menjadi daftar material yang siap diajukan.'],
            ['inventory_2', 'Prioritas Alokasi Stok', 'Alokasi stok khusus proyek tender dan pengiriman bertahap sesuai jadwal lapangan.'],
            ['local_shipping', 'Pengiriman Terjadwal', 'Armada sendiri dengan jadwal drop yang disepakati, termasuk pengiriman malam untuk area padat.'],
        ] as $index => [$icon, $title, $description]) {
            Feature::query()->updateOrCreate(['section' => 'b2b_benefit', 'title' => $title], [
                'icon' => $icon,
                'description' => $description,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }

        foreach ([
            ['SNI', 'Standar Nasional Indonesia', 'Produk struktural bersertifikat SNI', 'success'],
            ['ISO', 'ISO 9001:2015', 'Sistem manajemen mutu teraudit', 'info'],
            ['KAN', 'KAN Terakreditasi', 'Laboratorium uji terakreditasi nasional', 'primary'],
            ['PKP', 'PKP / DJP', 'Faktur pajak resmi dan PPN sesuai ketentuan', 'promo'],
        ] as $index => [$code, $title, $subtitle, $tone]) {
            CompanyCertification::query()->updateOrCreate(['code' => $code], [
                'title' => $title,
                'subtitle' => $subtitle,
                'tone' => $tone,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }

        foreach ([
            ['Ir. Bambang Trihatmojo', 'Project Director', 'PT Nusa Graha Utama', 'KaryaMaterial menyuplai 320 ton besi beton dan 14.000 sak semen tanpa pernah telat 1 haripun dari jadwal cor kami. Timbangan akurat dan faktur pajaknya selalu tertib.', 'Perumahan Grand Bekasi', '180 Unit Rumah'],
            ['Hendrik S.T.', 'Site Manager', 'PT Total Citra Kontraktor', 'Pengiriman bertahap ke gudang proyek berjalan rapi. Tim sales responsif saat ada perubahan volume dan spesifikasi di tengah pekerjaan.', 'Pabrik & Pergudangan KIIC Karawang', 'Gudang 5.000 m²'],
            ['Denny Wijaya', 'Owner', 'CV Bangun Mitra Sejahtera', 'Harga partai untuk granit dan cat membantu margin proyek ruko kami. Barang datang sesuai jadwal dan kondisi baik.', 'Renovasi Kompleks Ruko Gading Serpong', '12 Unit Ruko 3 Lt'],
        ] as $index => [$name, $role, $company, $quote, $projectLabel, $projectMeta]) {
            Testimonial::query()->updateOrCreate(['name' => $name], [
                'role' => $role,
                'company' => $company,
                'quote' => $quote,
                'rating' => 5,
                'project_label' => $projectLabel,
                'project_meta' => $projectMeta,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }

        foreach ([
            [
                'title' => 'Perumahan Grand Bekasi',
                'category' => 'Residential',
                'description' => 'Suplai besi beton, semen, dan bata ringan untuk 180 unit rumah tahap pertama.',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD0BX19mxInfm_vUFN2QASjZmjFnUElAiz5CtO_Pu5M3UrYYS8ndzrK584vbLnKZzRlNc1N9H-QFEQqXNifUeSXcYPx3DrAWBs1FT92zXi87GALESXVPqkenxDJmvUe6p7rgSLyzPmKIntCa-gwM7VzUVdGvEQW2___5P1ZoF604cwqLpf-CUTmTpqBk802PSb3KSrwpLh8R4Csy8uNz28DYW8A5lFpxY-94knBYf20VTpTwX22YrLh',
                'status_label' => 'Selesai',
                'specs' => [['label' => 'Besi Beton', 'value' => '320 Ton'], ['label' => 'Semen', 'value' => '14.000 Sak']],
                'footer_note' => 'Pengiriman bertahap 18 bulan',
            ],
            [
                'title' => 'Pabrik & Pergudangan KIIC Karawang',
                'category' => 'Industrial',
                'description' => 'Struktur baja, beton readymix, dan material finishing gudang logistik 5.000 m².',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDK9e2nr0xSIYQUuWrDCACrqPt8G0eh0h_gvE6l1xwfV8Wlj2qEVVrnpMJWiPtmV0NeZMwy9Fzbin3mPSw0EptScU5B0vHyeOHVBOxjSO2EWh9RZKoa01Tyewfa0c5k_BYZBIgH4Ztbq-BjwWh2mb1GPgR0fdziTApYNnm6GRfNC1aLZRN6cs_CC8NPA5t3JW0paxPu6SywIOIbo7fAU9RR_PphNMu7fexZgwxAP1Ln1JgQhriVMv9W',
                'status_label' => 'Selesai',
                'specs' => [['label' => 'Luas', 'value' => '5.000 m²'], ['label' => 'Struktur', 'value' => 'Baja & Beton']],
                'footer_note' => 'Drop material malam hari',
            ],
            [
                'title' => 'Renovasi Kompleks Ruko Gading Serpong',
                'category' => 'Commercial',
                'description' => 'Granit, cat eksterior, dan waterproofing untuk 12 unit ruko tiga lantai.',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCur_z_k-OPjL1sSmNu0JbLkTDrQYFYjqS7dS1TWj6yalYUCQSXBnFnGD3lZm2iKwOYyKNrYF-2TVmKWXbSWORqs0_bK9xApgLjpptlQA4ceEb8bb6pC-9hfZGeehylIUfvWrtJTCLQj0Z0B99caz9b6ZQNw06qr6C9yrdfwJ4V0AZACftpmc21gl55K7Pv6is4BTKZ1gI9xP2WAn6GLhE1A8oNmrq2wv0S1cXKup6yWnv8pTw7bFIN',
                'status_label' => 'Berjalan',
                'specs' => [['label' => 'Unit', 'value' => '12 Ruko'], ['label' => 'Finishing', 'value' => 'Granit & Cat']],
                'footer_note' => 'Pengiriman sesuai tahap renovasi',
            ],
        ] as $index => $project) {
            Project::query()->updateOrCreate(['title' => $project['title']], [
                ...$project,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }

        foreach ([
            ['Apakah ada minimum order untuk harga partai?', 'Harga partai berlaku mulai volume yang tertera pada tier produk. Untuk proyek besar, tim sales dapat menyusun penawaran khusus berdasarkan BoQ.'],
            ['Bagaimana cara menghitung ongkos kirim?', 'Ongkos kirim dihitung dari lokasi gudang, volume, dan berat material. Penawaran resmi sales mencantumkan rincian ongkir ke titik proyek.'],
            ['Apakah bisa membeli dengan termin pembayaran?', 'Ya. Kontraktor dengan legalitas lengkap dapat mengajukan termin TOP 14-60 hari melalui form RFQ atau tim sales.'],
            ['Apakah produk dilengkapi sertifikat?', 'Produk struktural dilengkapi SNI dan mill certificate pabrik. Dokumen dapat diminta melalui RFQ jenis document_request.'],
            ['Bagaimana kebijakan retur sisa material?', 'Sisa material yang masih tersegel dan tidak rusak dapat diajukan untuk buy-back sesuai ketentuan yang tercantum pada penawaran.'],
        ] as $index => [$question, $answer]) {
            Faq::query()->updateOrCreate(['question' => $question], [
                'answer' => $answer,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }
}
