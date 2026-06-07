<?php

namespace App\Http\Controllers;

use App\Models\Program;

class ProgramController extends Controller
{
    public function index()
    {
        return view('pages.programs.index', [
            'programs' => Program::active()->orderBy('sort_order')->get()->groupBy('level'),
        ]);
    }

    public function show(Program $program)
    {
        abort_unless($program->is_active, 404);

        return view('pages.programs.show', [
            'program' => $program,
            'related' => Program::active()->where('id', '!=', $program->id)->orderBy('sort_order')->take(3)->get(),
        ]);
    }
}
