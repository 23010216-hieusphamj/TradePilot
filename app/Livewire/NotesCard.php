<?php

namespace App\Livewire;

use App\Models\Lesson;
use Livewire\Component;

class NotesCard extends Component
{
    public Lesson $lesson;
    public string $content = '';
    public bool $justSaved = false;

    public function mount(Lesson $lesson): void
    {
        $this->lesson = $lesson;
        $this->content = optional(
            $lesson->notes()->where('user_id', auth()->id())->first()
        )->content ?? '';
    }

    public function save(): void
    {
        $this->validate(['content' => 'nullable|string|max:5000']);

        $this->lesson->notes()->updateOrCreate(
            ['user_id' => auth()->id()],
            ['content' => $this->content]
        );

        $this->justSaved = true;
        $this->dispatch('note-saved');
    }

    public function render()
    {
        return view('livewire.notes-card');
    }
}
