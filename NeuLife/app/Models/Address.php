<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * These fields can be set via the create() or update() methods,
     * ensuring safety against mass assignment vulnerabilities.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'recipient',
        'line1',
        'city',
        'zip',
        'phone',
        'is_default',
    ];

    /**
     * The attributes that should be cast.
     *
     * Ensures that the 'is_default' column is handled as a boolean in PHP.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_default' => 'boolean',
    ];

    // =======================================================
    // RELATIONSHIPS
    // =======================================================

    /**
     * Get the user that owns the address.
     *
     * Defines a many-to-one relationship: an address belongs to one user.
     * This is crucial for retrieving the addresses of the currently authenticated user.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}