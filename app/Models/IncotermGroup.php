<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IncotermGroup extends Model
{
    protected $fillable = ['lesson_id', 'name', 'order', 'color'];

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function rows(): HasMany
    {
        return $this->hasMany(IncotermRow::class)->orderBy('order');
    }
}
