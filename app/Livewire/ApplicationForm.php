<?php

namespace App\Livewire;

use App\Models\Application;
use App\Models\Program;
use Livewire\Component;

class ApplicationForm extends Component
{
    public ?int $program_id = null;
    public string $student_name = '';
    public string $student_grade = '';
    public string $parent_name = '';
    public string $phone = '';
    public string $email = '';
    public string $message = '';
    public bool $submitted = false;

    public function mount(?string $program = null): void
    {
        if ($program) {
            $this->program_id = Program::where('slug', $program)->value('id');
        }
    }

    protected function rules(): array
    {
        return [
            'program_id' => ['nullable', 'exists:programs,id'],
            'student_name' => ['required', 'string', 'min:3', 'max:120'],
            'student_grade' => ['nullable', 'string', 'max:60'],
            'parent_name' => ['nullable', 'string', 'max:120'],
            'phone' => ['required', 'string', 'min:7', 'max:30'],
            'email' => ['nullable', 'email', 'max:160'],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected array $messages = [
        'student_name.required' => 'Öğrenci adı zorunludur.',
        'student_name.min' => 'Öğrenci adı en az 3 karakter olmalıdır.',
        'phone.required' => 'Telefon numarası zorunludur.',
        'email.email' => 'Geçerli bir e-posta adresi giriniz.',
    ];

    public function submit(): void
    {
        $data = $this->validate();
        $data['status'] = 'new';

        Application::create($data);

        $this->submitted = true;
        $this->reset(['student_name', 'student_grade', 'parent_name', 'phone', 'email', 'message']);
    }

    public function render()
    {
        return view('livewire.application-form', [
            'programs' => Program::active()->orderBy('sort_order')->get(),
        ]);
    }
}
