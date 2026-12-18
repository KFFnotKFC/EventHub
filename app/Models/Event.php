<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'organizer_id',
        'category_id',
        'title',
        'description',
        'poster',
        'location',
        'start_date',
        'end_date',
        'registration_deadline',
        'quota',
        'price',
        'has_certificate',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'registration_deadline' => 'datetime',
            'reviewed_at' => 'datetime',
            'published_at' => 'datetime',
            'price' => 'decimal:2',
            'has_certificate' => 'boolean',
        ];
    }

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function audiences()
    {
        return $this->hasMany(EventAudience::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}