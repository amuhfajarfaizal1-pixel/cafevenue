<?php

namespace Database\Seeders;

use App\Models\AreaBlock;
use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\Cafe;
use App\Models\CafeMenu;
use App\Models\MasterAreaType;
use App\Models\MasterCategory;
use App\Models\MasterFacility;
use App\Models\ProposalTemplate;
use App\Models\Review;
use App\Models\User;
use App\Models\VenueArea;
use App\Models\VenueMessage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna (3 Peran Terpisah)
        $admin = User::create([
            'name' => 'Administrator CafeVenue',
            'email' => 'admin@cafevenue.id',
            'role' => User::ROLE_ADMIN,
            'organization_name' => 'CafeVenue Platform',
            'phone' => '0811-0000-0001',
            'is_active' => true,
            'password' => Hash::make('admin123'),
        ]);

        $himatik = User::create([
            'name' => 'Andi Fajri',
            'email' => 'himatik@pnup.ac.id',
            'role' => User::ROLE_ORGANIZER,
            'organization_name' => 'Himatik PNUP',
            'phone' => '0812-1111-2222',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        $ukmBahasa = User::create([
            'name' => 'Ade Azila',
            'email' => 'ukmbahasa@pnup.ac.id',
            'role' => User::ROLE_ORGANIZER,
            'organization_name' => 'UKM Bahasa PNUP',
            'phone' => '0812-3333-4444',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        $pakRahman = User::create([
            'name' => 'Pak Rahman',
            'email' => 'rahman@kopipelataran.id',
            'role' => User::ROLE_CAFE_OWNER,
            'organization_name' => 'Kopi Pelataran Group',
            'phone' => '0812-0000-1001',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        $ibuSari = User::create([
            'name' => 'Ibu Sari',
            'email' => 'sari@senjarooftop.id',
            'role' => User::ROLE_CAFE_OWNER,
            'organization_name' => 'Senja Rooftop',
            'phone' => '0812-0000-1003',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        $ownerBaru = User::create([
            'name' => 'Fahrul Setiaji',
            'email' => 'fahrul@teraskopi.id',
            'role' => User::ROLE_CAFE_OWNER,
            'organization_name' => 'Teras Kopi Baru',
            'phone' => '0812-0000-1004',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        // 2. Data Master (Admin CRUD)
        $catCoffee = MasterCategory::create(['name' => 'Coffee Shop', 'slug' => 'coffee-shop', 'description' => 'Kedai kopi kasual untuk bazar dan diskusi']);
        $catCommunity = MasterCategory::create(['name' => 'Cafe Komunitas', 'slug' => 'cafe-komunitas', 'description' => 'Cafe dengan ruang komunitas dan acara']);
        $catRooftop = MasterCategory::create(['name' => 'Cafe Rooftop', 'slug' => 'cafe-rooftop', 'description' => 'Cafe bernuansa terbuka di lantai atas']);

        $typeIndoor = MasterAreaType::create(['name' => 'Indoor', 'slug' => 'indoor', 'description' => 'Ruangan ber-AC di dalam cafe']);
        $typeOutdoor = MasterAreaType::create(['name' => 'Outdoor / Halaman', 'slug' => 'outdoor', 'description' => 'Area terbuka cocok untuk tenant bazar']);
        $typeRooftop = MasterAreaType::create(['name' => 'Rooftop', 'slug' => 'rooftop', 'description' => 'Area lantai atas dengan pemandangan kota']);
        $typePrivate = MasterAreaType::create(['name' => 'Private / Meeting Room', 'slug' => 'private-room', 'description' => 'Ruang tertutup untuk seminar/workshop']);

        foreach (['Listrik', 'Wi-Fi', 'AC', 'Meja 15 unit', 'Proyektor', 'Sound System', 'Tenda', 'Parkir Luas', 'Toilet VIP'] as $idx => $fname) {
            MasterFacility::create(['name' => $fname, 'slug' => 'fac-' . ($idx + 1), 'icon' => 'check']);
        }

        // 3. Cafe & Cabang (Multi-cafe per Pengelola)
        $kopiPelataran = Cafe::create([
            'owner_id' => $pakRahman->id,
            'category_id' => $catCoffee->id,
            'name' => 'Kopi Pelataran',
            'branch_name' => 'Tamalanrea',
            'district' => 'Tamalanrea',
            'address' => 'Jl. Perintis Kemerdekaan KM 10, Tamalanrea',
            'distance_km' => 1.2,
            'phone' => '0812-0000-1001',
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_holder' => 'Rahman Kopi Pelataran',
            'operating_hours' => '09.00–22.00',
            'venue_rules' => 'Dilarang membawa makanan/minuman komersial dari luar tanpa izin. Kebersihan tenant wajib dijaga.',
            'refund_policy' => 'Pembatalan H-7 atau lebih mendapat refund 50% DP. Pembatalan kurang dari H-3 tidak dapat refund.',
            'description' => 'Cafe strategis dekat kampus PNUP dengan area indoor nyaman dan halaman depan luas untuk bazar.',
            'cover_theme' => 0,
            'verification_status' => 'verified',
            'verified_at' => now(),
            'verified_by' => $admin->id,
            'is_active' => true,
        ]);

        $ruangSeduh = Cafe::create([
            'owner_id' => $pakRahman->id,
            'category_id' => $catCommunity->id,
            'name' => 'Ruang Seduh',
            'branch_name' => 'Panakkukang',
            'district' => 'Panakkukang',
            'address' => 'Jl. Boulevard No. 28, Panakkukang',
            'distance_km' => 4.8,
            'phone' => '0812-0000-1002',
            'bank_name' => 'BRI',
            'bank_account_number' => '0987654321001',
            'bank_account_holder' => 'Rahman Ruang Seduh',
            'operating_hours' => '08.00–23.00',
            'venue_rules' => 'Kapasitas sound maksimal 80 dB setelah pukul 21.00.',
            'refund_policy' => 'Reschedule gratis 1x maksimal H-5. Refund 50% DP jika batal H-7.',
            'description' => 'Cabang kedua Pak Rahman yang dilengkapi ruang komunitas berproyektor dan teras santai.',
            'cover_theme' => 1,
            'verification_status' => 'verified',
            'verified_at' => now(),
            'verified_by' => $admin->id,
            'is_active' => true,
        ]);

        $senjaRooftop = Cafe::create([
            'owner_id' => $ibuSari->id,
            'category_id' => $catRooftop->id,
            'name' => 'Senja Rooftop',
            'district' => 'Rappocini',
            'address' => 'Jl. Hertasning Raya No. 88, Rappocini',
            'distance_km' => 7.5,
            'phone' => '0812-0000-1003',
            'bank_name' => 'Mandiri',
            'bank_account_number' => '1520009988776',
            'bank_account_holder' => 'Sari Senja Rooftop',
            'operating_hours' => '15.00–24.00',
            'venue_rules' => 'Wajib memenuhi minimum spend pemesanan F&B untuk event di atas 80 orang.',
            'refund_policy' => 'DP hangus jika dibatalkan kurang dari H-7 kecuali force majeure hujan deras tanpa tenda.',
            'description' => 'Venue rooftop bernuansa senja untuk acara musik akustik, pameran kreatif, dan gathering.',
            'cover_theme' => 2,
            'verification_status' => 'verified',
            'verified_at' => now(),
            'verified_by' => $admin->id,
            'is_active' => true,
        ]);

        $terasKopi = Cafe::create([
            'owner_id' => $ownerBaru->id,
            'category_id' => $catCoffee->id,
            'name' => 'Teras Kopi Baru',
            'district' => 'Tamalanrea',
            'address' => 'Jl. Tamalanrea Raya Blok B No. 4',
            'distance_km' => 0.9,
            'phone' => '0812-0000-1004',
            'bank_name' => 'BSI',
            'bank_account_number' => '7711223344',
            'bank_account_holder' => 'Fahrul Teras Kopi',
            'operating_hours' => '10.00–22.00',
            'description' => 'Cafe baru dekat gerbang kampus yang siap menerima bazar UMKM mahasiswa.',
            'cover_theme' => 3,
            'verification_status' => 'pending',
            'is_active' => true,
        ]);

        // 4. Area Venue per Cafe
        $a1 = VenueArea::create([
            'cafe_id' => $kopiPelataran->id,
            'area_type_id' => $typeIndoor->id,
            'name' => 'Indoor Lantai 1',
            'capacity' => 60,
            'base_price' => 450000,
            'cooperation_scheme' => 'sewa',
            'cooperation_label' => 'Sewa tempat',
            'minimum_spend' => 0,
            'dp_percentage' => 30,
            'dp_deadline_hours' => 48,
            'operating_hours' => '09.00–22.00',
            'facilities' => ['Listrik', 'Meja 15 unit', 'Wi-Fi', 'AC'],
            'illustration_kind' => 0,
        ]);

        $a2 = VenueArea::create([
            'cafe_id' => $kopiPelataran->id,
            'area_type_id' => $typeOutdoor->id,
            'name' => 'Halaman Depan',
            'capacity' => 120,
            'base_price' => 200000,
            'cooperation_scheme' => 'sewa_bagi_hasil',
            'cooperation_label' => 'Sewa dasar + bagi hasil 10%',
            'minimum_spend' => 0,
            'dp_percentage' => 30,
            'dp_deadline_hours' => 48,
            'operating_hours' => '10.00–21.00',
            'facilities' => ['Listrik', 'Tenda', 'Parkir Luas'],
            'illustration_kind' => 1,
        ]);

        $a3 = VenueArea::create([
            'cafe_id' => $ruangSeduh->id,
            'area_type_id' => $typePrivate->id,
            'name' => 'Ruang Komunitas',
            'capacity' => 80,
            'base_price' => 900000,
            'cooperation_scheme' => 'sewa',
            'cooperation_label' => 'Sewa',
            'minimum_spend' => 0,
            'dp_percentage' => 30,
            'dp_deadline_hours' => 48,
            'operating_hours' => '08.00–23.00',
            'facilities' => ['Listrik', 'Proyektor', 'Wi-Fi', 'AC'],
            'illustration_kind' => 0,
        ]);

        $a4 = VenueArea::create([
            'cafe_id' => $ruangSeduh->id,
            'area_type_id' => $typeOutdoor->id,
            'name' => 'Teras Santai',
            'capacity' => 40,
            'base_price' => 300000,
            'cooperation_scheme' => 'sewa',
            'cooperation_label' => 'Sewa',
            'minimum_spend' => 0,
            'dp_percentage' => 30,
            'dp_deadline_hours' => 48,
            'operating_hours' => '08.00–23.00',
            'facilities' => ['Listrik', 'Wi-Fi'],
            'illustration_kind' => 3,
        ]);

        $a5 = VenueArea::create([
            'cafe_id' => $senjaRooftop->id,
            'area_type_id' => $typeRooftop->id,
            'name' => 'Rooftop Utama',
            'capacity' => 150,
            'base_price' => 1200000,
            'cooperation_scheme' => 'sewa_minimum_spend',
            'cooperation_label' => 'Sewa + minimum spend',
            'minimum_spend' => 2000000,
            'dp_percentage' => 30,
            'dp_deadline_hours' => 48,
            'operating_hours' => '15.00–24.00',
            'facilities' => ['Listrik', 'Sound System', 'Toilet VIP'],
            'illustration_kind' => 2,
        ]);

        VenueArea::create([
            'cafe_id' => $terasKopi->id,
            'area_type_id' => $typeOutdoor->id,
            'name' => 'Teras Utama',
            'capacity' => 50,
            'base_price' => 250000,
            'cooperation_scheme' => 'bagi_hasil',
            'cooperation_label' => 'Bagi hasil 10%',
            'minimum_spend' => 0,
            'dp_percentage' => 30,
            'dp_deadline_hours' => 48,
            'operating_hours' => '10.00–22.00',
            'facilities' => ['Listrik', 'Meja 15 unit'],
            'illustration_kind' => 3,
        ]);

        // 5. Menu Makanan, Minuman & Paket Event
        CafeMenu::create(['cafe_id' => $kopiPelataran->id, 'name' => 'Paket Bazar 30 Cup Kopi Susu', 'category' => 'Paket Event', 'price' => 450000, 'description' => '30 cup kopi susu gula aren siap saji untuk panitia/tamu']);
        CafeMenu::create(['cafe_id' => $kopiPelataran->id, 'name' => 'Snack Box Rapat & Seminar', 'category' => 'Snack Box', 'price' => 18000, 'description' => '2 kue tradisional + air mineral per kotak']);
        CafeMenu::create(['cafe_id' => $ruangSeduh->id, 'name' => 'Paket Coffee Break Komunitas', 'category' => 'Paket Event', 'price' => 750000, 'description' => 'Teh, kopi tubruk, dan gorengan untuk 40 peserta']);
        CafeMenu::create(['cafe_id' => $senjaRooftop->id, 'name' => 'Paket Gathering Rooftop', 'category' => 'Paket Event', 'price' => 2000000, 'description' => 'Paket F&B minimum spend untuk 50 orang']);

        // 6. Blokir Tanggal Contoh
        AreaBlock::create([
            'venue_area_id' => $a1->id,
            'blocked_date' => now()->addDays(16)->toDateString(),
            'reason' => 'Perawatan rutin AC dan interior',
            'created_by' => $pakRahman->id,
        ]);

        // 7. Booking Contoh
        Booking::create([
            'booking_code' => 'CV-DEMO-0001',
            'venue_area_id' => $a2->id,
            'organizer_id' => $himatik->id,
            'organizer_name' => 'Himatik PNUP',
            'event_name' => 'Campus Creative Market',
            'event_type' => 'Bazar',
            'event_date' => now()->addDays(10)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '18:00',
            'estimated_participants' => 100,
            'needed_facilities' => 'Tenda bazar dan 4 terminal listrik',
            'total_amount' => 200000,
            'dp_amount' => 60000,
            'dp_deadline' => now()->addDays(2),
            'status' => Booking::STATUS_TERKONFIRMASI,
            'payment_status' => Booking::PAY_TERVERIFIKASI,
        ]);

        Booking::create([
            'booking_code' => 'CV-DEMO-0002',
            'venue_area_id' => $a1->id,
            'organizer_id' => $ukmBahasa->id,
            'organizer_name' => 'UKM Bahasa PNUP',
            'event_name' => 'English Market Day',
            'event_type' => 'Bazar',
            'event_date' => now()->addDays(21)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '15:00',
            'estimated_participants' => 50,
            'needed_facilities' => '10 meja tenant dan proyektor',
            'total_amount' => 450000,
            'dp_amount' => 135000,
            'status' => Booking::STATUS_MENUNGGU,
            'payment_status' => Booking::PAY_BELUM_BAYAR,
        ]);

        // 8. Ulasan & Pesan
        Review::create(['venue_area_id' => $a1->id, 'user_id' => $himatik->id, 'reviewer_name' => 'PKK PNUP', 'rating' => 5, 'comment' => 'Listrik cukup dan pengelola cepat membalas.', 'is_visible' => true]);
        Review::create(['venue_area_id' => $a1->id, 'user_id' => $himatik->id, 'reviewer_name' => 'Himatik PNUP', 'rating' => 4, 'comment' => 'Nyaman untuk talkshow, agak sempit kalau tenant lebih dari 15.', 'is_visible' => true]);
        Review::create(['venue_area_id' => $a2->id, 'user_id' => $himatik->id, 'reviewer_name' => 'Himpunan Elektro', 'rating' => 5, 'comment' => 'Halaman luas, skema bagi hasilnya sangat masuk akal.', 'is_visible' => true]);
        Review::create(['venue_area_id' => $a5->id, 'user_id' => $ukmBahasa->id, 'reviewer_name' => 'UKM E-sport', 'rating' => 4, 'comment' => 'Suasana rooftop keren untuk malam puncak acara.', 'is_visible' => true]);

        VenueMessage::create([
            'venue_area_id' => $a1->id,
            'sender_id' => $ukmBahasa->id,
            'sender_name' => 'UKM Bahasa PNUP',
            'message' => 'Apakah diperbolehkan membawa stand banner tambahan di area pintu masuk?',
        ]);

        // 9. Templat Proposal
        ProposalTemplate::create([
            'title' => 'Templat Proposal Kerja Sama Bazar Cafe',
            'category' => 'Proposal Bazar',
            'description' => 'Kerangka lengkap proposal kerja sama penyewaan atau bagi hasil bazar organisasi mahasiswa.',
            'content' => "PROPOSAL KERJA SAMA KEGIATAN BAZAR\n\n1. LATAR BELAKANG\n[Isi nama organisasi dan tujuan kegiatan]\n\n2. NAMA & TEMA KEGIATAN\nNama Acara: ...\nTanggal & Jam: ...\nEstimasi Peserta: ...\n\n3. PENAWARAN KERJA SAMA VENUE\nSkema: Sewa / Bagi Hasil / Minimum Spend\nKebutuhan Fasilitas: Meja, Listrik, Sound System\n\n4. PENUTUP & KONTAK PANITIA\nNama Ketua Panitia / No. WA: ...",
            'created_by' => $admin->id,
            'is_active' => true,
        ]);

        ProposalTemplate::create([
            'title' => 'Templat Surat Permohonan Peminjaman / Sewa Tempat',
            'category' => 'Surat Resmi',
            'description' => 'Surat pengantar resmi panitia acara ke pengelola cafe.',
            'content' => "Nomor: .../PAN-BAZAR/...\nLampiran: 1 Berkas Proposal\nPerihal: Permohonan Kerja Sama Venue Acara\n\nKepada Yth. Pengelola Cafe [Nama Cafe]\nDi Tempat\n\nDengan hormat, kami dari [Nama Organisasi] bermaksud mengajukan permohonan booking area [Nama Area] pada tanggal [Tanggal] pukul [Jam]...\n\nHormat kami,\nPanitia Pelaksana",
            'created_by' => $admin->id,
            'is_active' => true,
        ]);

        AuditLog::create([
            'actor_id' => $admin->id,
            'actor_name' => $admin->name,
            'actor_role' => $admin->role,
            'action' => 'system.seeded',
            'target_type' => Cafe::class,
            'target_id' => $kopiPelataran->id,
            'description' => 'Inisialisasi data awal CafeVenue (3 cafe terverifikasi, 1 menunggu verifikasi).',
            'ip_address' => '127.0.0.1',
            'created_at' => now(),
        ]);
    }
}
