<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'photo',
    ];

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }

        // Default avatar (SVG inline, tidak perlu file gambar)
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">'
             . '<rect width="100" height="100" fill="#cfd8d4"/>'
             . '<circle cx="50" cy="38" r="18" fill="#fff"/>'
             . '<path d="M14 100c0-22 16-38 36-38s36 16 36 38z" fill="#fff"/></svg>';

        return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
    }
}