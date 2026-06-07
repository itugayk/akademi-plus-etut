<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Application;
use App\Models\ExamSchedule;
use App\Models\Instructor;
use App\Models\Post;
use App\Models\Program;
use App\Models\SuccessStat;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@akademiplus.com'],
            [
                'name' => 'Akademi Plus Yönetici',
                'password' => Hash::make('password'),
            ]
        );

        $this->seedPrograms();
        $this->seedInstructors();
        $this->seedSuccessStats();
        $this->seedTestimonials();
        $this->seedAnnouncements();
        $this->seedExamSchedules();
        $this->seedPosts();
        $this->seedApplications();
    }

    private function seedPrograms(): void
    {
        $programs = [
            [
                'name' => 'LGS Tam Zamanlı Hazırlık',
                'level' => 'lgs',
                'subtitle' => '8. Sınıf · Hafta içi + hafta sonu yoğun program',
                'summary' => 'LGS\'ye giren öğrenciler için tüm dersleri kapsayan, deneme odaklı tam zamanlı hazırlık programı.',
                'description' => "LGS Tam Zamanlı Hazırlık programımız; Türkçe, Matematik, Fen Bilimleri, T.C. İnkılap Tarihi, Din Kültürü ve İngilizce derslerini kapsar.\n\nKonu anlatımı, soru çözüm kampları, haftalık deneme sınavları ve birebir ödev takibi ile öğrencilerimizi sınava en iyi şekilde hazırlıyoruz. Küçük gruplar sayesinde her öğrenciye özel ilgi gösteriyoruz.",
                'subjects' => ['Türkçe', 'Matematik', 'Fen Bilimleri', 'T.C. İnkılap Tarihi', 'Din Kültürü', 'İngilizce'],
                'duration' => '8 ay',
                'schedule' => 'Hafta içi 4 gün + Cumartesi',
                'capacity' => 18,
                'enrolled' => 14,
                'price' => 34500,
                'icon' => 'heroicon-o-academic-cap',
                'color' => 'brand',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'YKS (TYT + AYT) Hazırlık',
                'level' => 'yks',
                'subtitle' => '11-12. Sınıf ve mezunlar',
                'summary' => 'TYT ve AYT\'yi birlikte kapsayan, alan bazlı koçluk destekli üniversite hazırlık programı.',
                'description' => "YKS Hazırlık programımız sayısal, eşit ağırlık ve sözel alanların tümüne özel ders planı sunar.\n\nAlanında uzman eğitmenlerle TYT ve AYT konularını eksiksiz tamamlıyor, düzenli deneme sınavları ve birebir koçluk görüşmeleriyle öğrencinin gelişimini takip ediyoruz.",
                'subjects' => ['Matematik', 'Fizik', 'Kimya', 'Biyoloji', 'Türkçe', 'Tarih', 'Coğrafya'],
                'duration' => '9 ay',
                'schedule' => 'Hafta içi 5 gün',
                'capacity' => 16,
                'enrolled' => 11,
                'price' => 39500,
                'icon' => 'heroicon-o-rocket-launch',
                'color' => 'accent',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Birebir Özel Ders',
                'level' => 'birebir',
                'subtitle' => 'Tüm kademeler · Esnek saatler',
                'summary' => 'Öğrencinin ihtiyacına göre planlanan, tek öğretmen-tek öğrenci formatında özel ders.',
                'description' => "Birebir özel ders programımızda öğrencinin eksik olduğu konular tespit edilir ve tamamen kişiye özel bir çalışma planı hazırlanır.\n\nEsnek gün ve saat seçenekleriyle, öğrencinin temposuna uygun, maksimum verim hedefleyen bir çalışma sunuyoruz.",
                'subjects' => ['Matematik', 'Fizik', 'Kimya', 'Biyoloji', 'Türkçe', 'İngilizce'],
                'duration' => 'Esnek (paket bazlı)',
                'schedule' => 'Öğrenciyle planlanır',
                'capacity' => 1,
                'enrolled' => 0,
                'price' => 850,
                'icon' => 'heroicon-o-user',
                'color' => 'brand',
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'name' => 'Grup Dersleri & Etüt',
                'level' => 'grup',
                'subtitle' => '5-8. Sınıf · 4-6 kişilik gruplar',
                'summary' => 'Küçük gruplarda konu tekrarı, ödev desteği ve düzenli etütlerle okul başarısını yükseltin.',
                'description' => "Grup dersleri ve etüt programımız, okul derslerini desteklemek isteyen öğrenciler için idealdir.\n\n4-6 kişilik küçük gruplarda konu tekrarı yapıyor, ödevlere destek veriyor ve düzenli ölçme-değerlendirme ile öğrencinin gelişimini izliyoruz.",
                'subjects' => ['Matematik', 'Fen Bilimleri', 'Türkçe', 'İngilizce'],
                'duration' => 'Dönemlik',
                'schedule' => 'Hafta içi 3 gün',
                'capacity' => 6,
                'enrolled' => 4,
                'price' => 18500,
                'icon' => 'heroicon-o-users',
                'color' => 'accent',
                'is_featured' => false,
                'sort_order' => 4,
            ],
        ];

        foreach ($programs as $data) {
            Program::updateOrCreate(['slug' => Str::slug($data['name'])], $data);
        }
    }

    private function seedInstructors(): void
    {
        $instructors = [
            ['name' => 'Elif Yıldız', 'title' => 'Kurucu & Matematik Eğitmeni', 'branch' => 'Matematik', 'experience_years' => 14, 'bio' => 'LGS ve YKS matematik alanında 14 yıllık deneyim. Soru çözüm teknikleri ve hızlı çözüm yöntemleriyle tanınır.'],
            ['name' => 'Mert Kaya', 'title' => 'Fen Bilimleri Eğitmeni', 'branch' => 'Fen Bilimleri', 'experience_years' => 10, 'bio' => 'Deney odaklı öğretim yaklaşımıyla fen bilimlerini sevdiren, öğrenci dostu bir eğitmen.'],
            ['name' => 'Zeynep Demir', 'title' => 'Türkçe & Edebiyat Eğitmeni', 'branch' => 'Türkçe', 'experience_years' => 12, 'bio' => 'Paragraf ve anlam bilgisinde uzman. Okuma alışkanlığı kazandırmaya odaklanır.'],
            ['name' => 'Burak Şahin', 'title' => 'Fizik Eğitmeni', 'branch' => 'Fizik', 'experience_years' => 9, 'bio' => 'AYT fizik konularını günlük hayatla ilişkilendirerek anlatan tecrübeli eğitmen.'],
            ['name' => 'Ayşe Çelik', 'title' => 'Kimya Eğitmeni', 'branch' => 'Kimya', 'experience_years' => 8, 'bio' => 'Kavram haritaları ve pratik formüllerle kimyayı kolaylaştıran eğitmen.'],
            ['name' => 'Can Aydın', 'title' => 'Rehberlik & Koçluk', 'branch' => 'Rehberlik', 'experience_years' => 11, 'bio' => 'Sınav kaygısı yönetimi ve motivasyon koçluğu konusunda uzman psikolojik danışman.'],
        ];

        foreach ($instructors as $i => $data) {
            $data['sort_order'] = $i + 1;
            Instructor::updateOrCreate(['slug' => Str::slug($data['name'])], $data);
        }
    }

    private function seedSuccessStats(): void
    {
        $stats = [
            ['label' => 'Mezun Öğrenci', 'value' => 2400, 'suffix' => '+', 'icon' => 'heroicon-o-user-group', 'sort_order' => 1],
            ['label' => 'Fen/Anadolu Lisesi Yerleşen', 'value' => 380, 'suffix' => '+', 'icon' => 'heroicon-o-academic-cap', 'sort_order' => 2],
            ['label' => 'Veli Memnuniyeti', 'value' => 98, 'suffix' => '%', 'icon' => 'heroicon-o-heart', 'sort_order' => 3],
            ['label' => 'Yıllık Tecrübe', 'value' => 15, 'suffix' => '+', 'icon' => 'heroicon-o-trophy', 'sort_order' => 4],
        ];

        foreach ($stats as $data) {
            SuccessStat::updateOrCreate(['label' => $data['label']], $data);
        }
    }

    private function seedTestimonials(): void
    {
        $items = [
            ['name' => 'Selin A.', 'role' => 'mezun', 'detail' => 'LGS 2025 · Fen Lisesi', 'rating' => 5, 'content' => 'Küçük gruplar sayesinde öğretmenlerim beni çok yakından takip etti. Deneme sınavları gerçek sınava beni çok iyi hazırladı.'],
            ['name' => 'Murat B.', 'role' => 'veli', 'detail' => 'LGS öğrenci velisi', 'rating' => 5, 'content' => 'Ödev takip sistemi ve düzenli veli bilgilendirmeleri sayesinde çocuğumun gelişimini adım adım izleyebildim. Gönül rahatlığıyla tavsiye ederim.'],
            ['name' => 'Ece K.', 'role' => 'mezun', 'detail' => 'YKS 2024 · Tıp Fakültesi', 'rating' => 5, 'content' => 'Birebir koçluk görüşmeleri motivasyonumu hiç düşürmedi. Hedefime ulaşmamda en büyük pay Akademi Plus\'ın.'],
            ['name' => 'Hakan T.', 'role' => 'veli', 'detail' => 'YKS öğrenci velisi', 'rating' => 5, 'content' => 'Eğitmen kadrosu gerçekten alanında uzman. Oğlumun matematik korkusu tamamen geçti.'],
            ['name' => 'Defne Y.', 'role' => 'ogrenci', 'detail' => '8. Sınıf', 'rating' => 5, 'content' => 'Etütlerde anlamadığım her konuyu tekrar tekrar sorabiliyorum. Burada ders çalışmak çok keyifli.'],
        ];

        foreach ($items as $i => $data) {
            $data['sort_order'] = $i + 1;
            Testimonial::updateOrCreate(['name' => $data['name'], 'content' => $data['content']], $data);
        }
    }

    private function seedAnnouncements(): void
    {
        $items = [
            ['title' => '2026 Yaz Dönemi Ön Kayıtları Başladı', 'type' => 'kayit', 'is_pinned' => true, 'starts_at' => Carbon::parse('2026-06-15'), 'body' => 'Erken kayıt avantajlarından yararlanmak için kontenjanlar dolmadan ön başvurunuzu yapın.'],
            ['title' => 'Haziran Ayı LGS Genel Deneme Sınavı', 'type' => 'deneme', 'starts_at' => Carbon::parse('2026-06-21'), 'body' => 'Tüm 8. sınıf öğrencilerimiz için gerçek sınav formatında genel deneme uygulanacaktır.'],
            ['title' => 'Veli Bilgilendirme Toplantısı', 'type' => 'etkinlik', 'starts_at' => Carbon::parse('2026-06-28'), 'body' => 'Dönem sonu gelişim değerlendirmesi ve yaz programı tanıtımı için tüm velilerimizi bekliyoruz.'],
        ];

        foreach ($items as $data) {
            Announcement::updateOrCreate(['title' => $data['title']], $data);
        }
    }

    private function seedExamSchedules(): void
    {
        $items = [
            ['title' => 'LGS Genel Deneme #6', 'exam_type' => 'lgs', 'held_at' => Carbon::parse('2026-06-21 10:00'), 'duration' => '155 dk', 'capacity' => 120, 'location' => 'Ana Kampüs - A Blok', 'description' => 'Gerçek sınav formatında, optik okumalı genel deneme.'],
            ['title' => 'TYT Deneme Sınavı #4', 'exam_type' => 'tyt', 'held_at' => Carbon::parse('2026-06-22 10:00'), 'duration' => '165 dk', 'capacity' => 80, 'location' => 'Ana Kampüs - B Blok', 'description' => 'TYT formatında 120 soruluk deneme.'],
            ['title' => 'AYT Deneme Sınavı #4', 'exam_type' => 'ayt', 'held_at' => Carbon::parse('2026-06-22 14:00'), 'duration' => '180 dk', 'capacity' => 80, 'location' => 'Ana Kampüs - B Blok', 'description' => 'Sayısal, EA ve sözel oturumları içerir.'],
            ['title' => 'LGS Genel Deneme #7', 'exam_type' => 'lgs', 'held_at' => Carbon::parse('2026-07-05 10:00'), 'duration' => '155 dk', 'capacity' => 120, 'location' => 'Ana Kampüs - A Blok', 'description' => 'Yaz dönemi ilk genel denemesi.'],
        ];

        foreach ($items as $data) {
            ExamSchedule::updateOrCreate(['title' => $data['title']], $data);
        }
    }

    private function seedPosts(): void
    {
        $items = [
            ['title' => 'LGS\'de Son 30 Gün: Verimli Çalışma Rehberi', 'category' => 'sinav-rehberi', 'author' => 'Elif Yıldız', 'read_minutes' => 5, 'excerpt' => 'Sınava az kala paniklemeden, doğru stratejiyle nasıl çalışılır? İşte adım adım yol haritası.', 'body' => "Sınava son 30 gün kala yeni konulara girmek yerine eksik olduğunuz konuları tekrar etmeye odaklanın.\n\nHer gün en az bir deneme çözün ve yanlışlarınızı mutlaka analiz edin. Uyku düzeninizi sınav saatine göre ayarlayın.\n\nUnutmayın: Bu süreçte motivasyonunuzu korumak, çözdüğünüz soru sayısı kadar önemlidir."],
            ['title' => 'Sınav Kaygısıyla Başa Çıkmanın 7 Yolu', 'category' => 'motivasyon', 'author' => 'Can Aydın', 'read_minutes' => 4, 'excerpt' => 'Sınav kaygısı doğaldır ama yönetilebilir. Uzman rehberlik gözünden pratik öneriler.', 'body' => "Nefes egzersizleri, düzenli mola ve gerçekçi hedefler kaygıyı azaltmanın en etkili yollarıdır.\n\nKendinizi başkalarıyla kıyaslamak yerine kendi gelişiminize odaklanın. Küçük başarıları kutlamayı unutmayın."],
            ['title' => 'Veliler İçin: Çocuğunuzu Sınav Sürecinde Nasıl Desteklersiniz?', 'category' => 'veli', 'author' => 'Can Aydın', 'read_minutes' => 6, 'excerpt' => 'Doğru destek, baskı kurmadan motive etmekten geçer. Velilere özel öneriler.', 'body' => "Çocuğunuza güven duyduğunuzu hissettirin ve sonuç odaklı değil, çaba odaklı bir dil kullanın.\n\nBeslenme ve uyku düzenine dikkat edin. Sınavı bir 'son' değil, bir 'aşama' olarak çerçeveleyin."],
            ['title' => 'YKS Tercih Döneminde Dikkat Edilmesi Gerekenler', 'category' => 'sinav-rehberi', 'author' => 'Elif Yıldız', 'read_minutes' => 7, 'excerpt' => 'Puanını en doğru şekilde değerlendirmek için tercih stratejileri.', 'body' => "Tercih listenizi hayalleriniz, gerçekçi seçenekleriniz ve garanti tercihlerinizle dengeli bir şekilde oluşturun.\n\nGeçmiş yıl taban puanlarını ve kontenjan değişimlerini mutlaka inceleyin."],
        ];

        foreach ($items as $i => $data) {
            $data['slug'] = Str::slug($data['title']);
            $data['published_at'] = Carbon::now()->subDays(($i + 1) * 4);
            Post::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }

    private function seedApplications(): void
    {
        $lgs = Program::where('level', 'lgs')->first();
        $yks = Program::where('level', 'yks')->first();

        $items = [
            ['program_id' => $lgs?->id, 'student_name' => 'Ahmet Yılmaz', 'student_grade' => '8. Sınıf', 'parent_name' => 'Fatma Yılmaz', 'phone' => '0532 111 22 33', 'email' => 'fatma@example.com', 'status' => 'new', 'message' => 'Yaz programı hakkında bilgi almak istiyoruz.'],
            ['program_id' => $yks?->id, 'student_name' => 'Beren Aksoy', 'student_grade' => '12. Sınıf', 'parent_name' => 'Kemal Aksoy', 'phone' => '0541 222 33 44', 'email' => 'kemal@example.com', 'status' => 'contacted', 'message' => 'Sayısal alan için kayıt düşünüyoruz.'],
            ['program_id' => $lgs?->id, 'student_name' => 'Deniz Korkmaz', 'student_grade' => '7. Sınıf', 'parent_name' => 'Selma Korkmaz', 'phone' => '0505 333 44 55', 'email' => null, 'status' => 'enrolled', 'message' => null],
        ];

        foreach ($items as $data) {
            Application::updateOrCreate(
                ['student_name' => $data['student_name'], 'phone' => $data['phone']],
                $data
            );
        }
    }
}
