<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\ExamSchedule;
use App\Models\Instructor;
use App\Models\Post;
use App\Models\Program;
use App\Models\SuccessStat;
use App\Models\Testimonial;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'featuredPrograms' => Program::active()->orderBy('sort_order')->get(),
            'instructors' => Instructor::active()->orderBy('sort_order')->take(4)->get(),
            'stats' => SuccessStat::orderBy('sort_order')->get(),
            'testimonials' => Testimonial::published()->orderBy('sort_order')->take(3)->get(),
            'posts' => Post::published()->latest('published_at')->take(3)->get(),
            'announcements' => Announcement::published()->orderByDesc('is_pinned')->orderByDesc('starts_at')->take(3)->get(),
            'exams' => ExamSchedule::upcoming()->take(3)->get(),
        ]);
    }

    public function instructors()
    {
        return view('pages.instructors', [
            'instructors' => Instructor::active()->orderBy('sort_order')->get(),
        ]);
    }

    public function success()
    {
        return view('pages.success', [
            'stats' => SuccessStat::orderBy('sort_order')->get(),
            'testimonials' => Testimonial::published()->orderBy('sort_order')->get(),
        ]);
    }

    public function contact()
    {
        return view('pages.contact', [
            'exams' => ExamSchedule::upcoming()->take(5)->get(),
        ]);
    }

    public function apply()
    {
        return view('pages.apply', [
            'programs' => Program::active()->orderBy('sort_order')->get(),
            'selected' => request('program'),
        ]);
    }
}
