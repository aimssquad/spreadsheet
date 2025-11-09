<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FormEntryValue extends Model
{
    protected $fillable = [
        'entry_id',
        'field_id',
        'value',
    ];

    public function entry(): BelongsTo
    {
        return $this->belongsTo(FormEntry::class, 'entry_id');
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(FormField::class, 'field_id');
    }
}
