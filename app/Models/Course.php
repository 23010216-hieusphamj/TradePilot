<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = ['title', 'slug', 'description'];

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    public function progressFor(?int $userId): int
    {
        if (! $userId) {
            return 0;
        }

        $total = $this->lessons()->count();
        $done = $this->lessons()
            ->whereHas('completions', fn ($q) => $q->where('user_id', $userId))
            ->count();

        return $total ? (int) round($done / $total * 100) : 0;
    }
}
