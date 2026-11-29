<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @zettly-code ZC-ZETTY-SCHEMA-SPLIT-NOTE-001
 * @purpose Read/write model for the physically separated notes table.
 * @invariant Note rows live only in notes; legacy Todo::notes() rows remain available until MCP rolls over.
 */
class Note extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'organization_id', 'title', 'description', 'archived', 'archived_at',
    ];

    protected $casts = [
        'archived' => 'boolean',
        'archived_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
