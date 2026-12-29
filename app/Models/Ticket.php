<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'description',
        'status',
        'category_id',
        'user_id',
        'technician_id',
        'resolved_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'category_id' => 'integer',
            'user_id' => 'integer',
            'technician_id' => 'integer',
            'resolved_at' => 'timestamp',
        ];
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public const DOZVOLJENI_PRELAZI = [
        'new'         => ['assigned'],
        'assigned'    => ['in_progress', 'new'],
        'in_progress' => ['resolved', 'new'],
        'resolved'    => ['closed', 'in_progress'],
        'closed'      => [],
    ];

    public function mozeDaPrelaziU(string $novoStanje): bool
    {
        return in_array($novoStanje, self::DOZVOLJENI_PRELAZI[$this->status] ?? [], true);
    }

}
