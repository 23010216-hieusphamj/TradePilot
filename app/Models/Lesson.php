<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    protected $fillable = [
        'course_id', 'section_number', 'title', 'slug',
        'subtitle', 'order', 'content_html', 'example_html',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function incotermGroups(): HasMany
    {
        return $this->hasMany(IncotermGroup::class)->orderBy('order');
    }

    public function quizQuestions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class)->orderBy('order');
    }

    public function references(): HasMany
    {
        return $this->hasMany(LessonReference::class)->orderBy('order');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(LessonNote::class);
    }

    public function completions(): HasMany
    {
        return $this->hasMany(LessonCompletion::class);
    }
}
