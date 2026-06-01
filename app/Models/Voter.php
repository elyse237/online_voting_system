<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voter extends Model
{
    protected $fillable = ['name', 'national_id', 'email', 'phone', 'photo', 'user_id', 'election_id', 'has_voted'];

    protected function casts(): array
    {
        return [
            'has_voted' => 'boolean',
        ];
    }

    public function vote()
    {
        return $this->hasOne(Vote::class);
    }

    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
