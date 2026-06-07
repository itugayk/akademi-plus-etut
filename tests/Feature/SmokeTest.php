<?php

namespace Tests\Feature;

use App\Livewire\ApplicationForm;
use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_load(): void
    {
        foreach (['/', '/programlar', '/egitmenler', '/basarilarimiz', '/blog', '/kayit', '/iletisim'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_admin_pages_load_when_authenticated(): void
    {
        $this->actingAs(User::first());

        foreach ([
            '/admin',
            '/admin/programs',
            '/admin/instructors',
            '/admin/applications',
            '/admin/announcements',
            '/admin/exam-schedules',
            '/admin/posts',
            '/admin/testimonials',
            '/admin/success-stats',
        ] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_application_form_submits(): void
    {
        $before = Application::count();

        Livewire::test(ApplicationForm::class)
            ->set('student_name', 'Test Öğrenci')
            ->set('phone', '0555 000 00 00')
            ->set('email', 'test@example.com')
            ->call('submit')
            ->assertSet('submitted', true);

        $this->assertSame($before + 1, Application::count());
    }

    public function test_application_form_validates(): void
    {
        Livewire::test(ApplicationForm::class)
            ->set('student_name', '')
            ->set('phone', '')
            ->call('submit')
            ->assertHasErrors(['student_name', 'phone']);
    }
}
