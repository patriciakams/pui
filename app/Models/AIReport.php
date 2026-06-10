<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AIReport extends Model
{
    use HasFactory;

    protected $table = 'ai_reports';

    protected $fillable = [
        'publication_id',
        'score',
        'decision',
        'justification',
    ];

    public function publication(): BelongsTo
    {
        return $this->belongsTo(Publication::class);
    }
}