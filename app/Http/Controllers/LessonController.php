<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function courses()
    {
        $courses = Course::withCount('lessons')->get();

        return view('courses.index', compact('courses'));
    }

    public function show(Course $course, Lesson $lesson)
    {
        $lesson->load(['incotermGroups.rows', 'quizQuestions.options', 'references']);

        // Bài học trước / sau để render nút mũi tên điều hướng
        $siblings = $course->lessons()->orderBy('order')->pluck('id');
        $currentIndex = $siblings->search($lesson->id);

        $previousLesson = $currentIndex > 0
            ? Lesson::find($siblings[$currentIndex - 1])
            : null;

        $nextLesson = $currentIndex < $siblings->count() - 1
            ? Lesson::find($siblings[$currentIndex + 1])
            : null;

        $note = auth()->check()
            ? $lesson->notes()->where('user_id', auth()->id())->first()
            : null;

        return view('lessons.show', compact(
            'course', 'lesson', 'previousLesson', 'nextLesson', 'note'
        ));
    }

    public function saveNote(Request $request, Lesson $lesson)
    {
        $data = $request->validate([
            'content' => ['nullable', 'string', 'max:5000'],
        ]);

        $lesson->notes()->updateOrCreate(
            ['user_id' => auth()->id()],
            ['content' => $data['content'] ?? '']
        );

        return back()->with('status', 'note-saved');
    }
}
