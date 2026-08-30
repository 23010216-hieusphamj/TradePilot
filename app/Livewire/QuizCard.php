<?php

namespace App\Livewire;

use App\Models\Lesson;
use Livewire\Component;

class QuizCard extends Component
{
    public Lesson $lesson;
    public int $questionIndex = 0;
    public ?int $selectedOptionId = null;
    public bool $checked = false;

    public function mount(Lesson $lesson): void
    {
        $this->lesson = $lesson->load('quizQuestions.options');
    }

    public function getCurrentQuestionProperty()
    {
        return $this->lesson->quizQuestions[$this->questionIndex] ?? null;
    }

    public function select(int $optionId): void
    {
        if ($this->checked) {
            return;
        }
        $this->selectedOptionId = $optionId;
    }

    public function check(): void
    {
        if ($this->selectedOptionId) {
            $this->checked = true;
        }
    }

    public function next(): void
    {
        $total = $this->lesson->quizQuestions->count();
        if ($this->questionIndex < $total - 1) {
            $this->questionIndex++;
            $this->selectedOptionId = null;
            $this->checked = false;
        }
    }

    public function render()
    {
        return view('livewire.quiz-card');
    }
}
