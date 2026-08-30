<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncotermRow extends Model
{
    protected $fillable = ['incoterm_group_id', 'code', 'name', 'meaning', 'order'];

    public function group(): BelongsTo
    {
        return $this->belongsTo(IncotermGroup::class, 'incoterm_group_id');
    }
}
