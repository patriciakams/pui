<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfficialInformation extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'source',
         'image',
        'validation_date',
        'validateur_id',
    ];

    protected $casts = [
        'validation_date' => 'datetime',
    ];

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validateur_id');
    }
}
