<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Event;
use App\Models\Proposal;
use App\Models\Registration;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users (Admin, Panitia, Mahasiswa)
        $admin = User::create([
            'name' => 'Admin Kemahasiswaan',
            'username' => 'admin',
            'email' => 'admin@eventkita.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'organization' => 'Biro Kemahasiswaan Kampus',
            'phone' => '081100001111',
            'status' => 'active',
        ]);

        $panitia = User::create([
            'name' => 'Panitia HMIF',
            'username' => 'panitia_hmif',
            'email' => 'hmif@eventkita.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'panitia',
            'organization' => 'Himpunan Mahasiswa Informatika',
            'faculty' => 'Fakultas Ilmu Komputer',
            'phone' => '081200002222',
            'status' => 'active',
        ]);

        $mahasiswa = User::create([
            'name' => 'Andi Pratama',
            'username' => 'andi_pratama',
            'email' => 'mahasiswa@eventkita.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
            'nim' => '230101001',
            'faculty' => 'Fakultas Ilmu Komputer',
            'phone' => '081300003333',
            'status' => 'active',
        ]);

        // 2. Categories
        $catSeminar = Category::create([
            'name' => 'Seminar & Kuliah Umum',
            'slug' => 'seminar-kuliah-umum',
            'description' => 'Seminar nasional, talkshow, dan kuliah tamu kampus.',
            'status' => 'active',
        ]);

        $catWorkshop = Category::create([
            'name' => 'Workshop & Pelatihan',
            'slug' => 'workshop-pelatihan',
            'description' => 'Pelatihan teknis dan praktik keterampilan mahasiswa.',
            'status' => 'active',
        ]);

        $catKompetisi = Category::create([
            'name' => 'Kompetisi & Lomba',
            'slug' => 'kompetisi-lomba',
            'description' => 'Ajang perlombaan akademik, teknologi, dan kreativitas.',
            'status' => 'active',
        ]);

        $catSeni = Category::create([
            'name' => 'Seni & Festival',
            'slug' => 'seni-festival',
            'description' => 'Pertunjukan seni, musik, dan festival budaya kampus.',
            'status' => 'active',
        ]);

        // 3. Venues
        $venueAuditorium = Venue::create([
            'name' => 'Auditorium Utama Gedung Rektorat',
            'location' => 'Gedung Rektorat Lantai 1',
            'capacity' => 250,
            'description' => 'Auditorium utama berkapasitas besar dengan sound system dan proyektor.',
            'status' => 'available',
        ]);

        $venueLab = Venue::create([
            'name' => 'Lab Komputer Terpadu 2',
            'location' => 'Gedung Fakultas Ilmu Komputer Lt. 3',
            'capacity' => 45,
            'description' => 'Laboratorium praktikum komputer ber-AC.',
            'status' => 'available',
        ]);

        $venueInovasi = Venue::create([
            'name' => 'Gedung Innovation Center',
            'location' => 'Kawasan Sains Kampus',
            'capacity' => 150,
            'description' => 'Ruang kolaborasi dan hackathon.',
            'status' => 'available',
        ]);

        // 4. Proposals
        $proposal1 = Proposal::create([
            'organizer_id' => $panitia->id,
            'organizer_name' => 'Himpunan Mahasiswa Informatika',
            'organizer_contact' => '081200002222',
            'event_title' => 'National Tech & Innovation Summit 2026',
            'category_id' => $catSeminar->id,
            'description' => 'Forum tahunan teknologi, AI, dan karier digital bersama praktisi industri.',
            'proposal_summary' => 'Seminar nasional bagi 200 mahasiswa lintas fakultas.',
            'proposal_doc_url' => 'https://example.com/proposal-tech-summit.pdf',
            'event_date' => '2026-12-20',
            'start_time' => '09:00:00',
            'end_time' => '15:00:00',
            'estimated_participants' => 200,
            'estimated_budget' => 5500000,
            'venue_id' => $venueAuditorium->id,
            'status' => 'approved',
            'admin_notes' => 'Proposal disetujui. Silakan publikasikan event.',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
        ]);

        Proposal::create([
            'organizer_id' => $panitia->id,
            'organizer_name' => 'Himpunan Mahasiswa Informatika',
            'organizer_contact' => '081200002222',
            'event_title' => 'Workshop Cloud & DevOps Dasar',
            'category_id' => $catWorkshop->id,
            'description' => 'Pelatihan deployment aplikasi web modern menggunakan server cloud.',
            'proposal_summary' => 'Pelatihan intensif 1 hari untuk 40 peserta.',
            'event_date' => '2027-01-18',
            'start_time' => '13:00:00',
            'end_time' => '17:00:00',
            'estimated_participants' => 40,
            'estimated_budget' => 1800000,
            'venue_id' => $venueLab->id,
            'status' => 'pending',
        ]);

        // 5. Published Events
        $event1 = Event::create([
            'proposal_id' => $proposal1->id,
            'organizer_id' => $panitia->id,
            'category_id' => $catSeminar->id,
            'venue_id' => $venueAuditorium->id,
            'title' => 'National Tech & Innovation Summit 2026',
            'slug' => 'national-tech-innovation-summit-2026',
            'description' => 'National Tech & Innovation Summit 2026 merupakan forum tahunan yang mempertemukan mahasiswa, akademisi, dan praktisi teknologi untuk membahas transformasi digital serta kecerdasan buatan (AI).',
            'event_date' => '2026-12-20',
            'start_time' => '09:00:00',
            'end_time' => '15:00:00',
            'registration_deadline' => '2026-12-19 23:59:00',
            'quota' => 200,
            'registration_count' => 1,
            'status' => 'published',
        ]);

        $event2 = Event::create([
            'organizer_id' => $panitia->id,
            'category_id' => $catWorkshop->id,
            'venue_id' => $venueLab->id,
            'title' => 'Bootcamp Full-Stack Web Laravel 12',
            'slug' => 'bootcamp-fullstack-web-laravel-12',
            'description' => 'Belajar membangun aplikasi web full-stack modern dari nol menggunakan Laravel 12, Bootstrap 5, jQuery AJAX, dan MySQL.',
            'event_date' => '2026-12-23',
            'start_time' => '13:00:00',
            'end_time' => '17:00:00',
            'registration_deadline' => '2026-12-22 23:59:00',
            'quota' => 40,
            'registration_count' => 0,
            'status' => 'published',
        ]);

        Event::create([
            'organizer_id' => $panitia->id,
            'category_id' => $catKompetisi->id,
            'venue_id' => $venueInovasi->id,
            'title' => 'Hackathon Smart Campus Challenge',
            'slug' => 'hackathon-smart-campus-challenge',
            'description' => 'Kompetisi pengembangan solusi digital untuk efisiensi layanan kampus selama 24 jam.',
            'event_date' => '2026-12-28',
            'start_time' => '08:00:00',
            'end_time' => '18:00:00',
            'registration_deadline' => '2026-12-26 23:59:00',
            'quota' => 100,
            'registration_count' => 0,
            'status' => 'published',
        ]);

        // 6. Registration awal untuk Mahasiswa demo
        Registration::create([
            'event_id' => $event1->id,
            'user_id' => $mahasiswa->id,
            'registration_code' => 'EK-2026-0001',
            'status' => 'approved',
            'attendance_status' => 'not_marked',
            'registered_at' => now(),
        ]);

        // 7. Initial Activity Log
        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'SEED_DATABASE',
            'description' => 'Inisialisasi data awal platform EVENT.KITA',
            'entity_type' => 'System',
            'entity_id' => 1,
        ]);
    }
}