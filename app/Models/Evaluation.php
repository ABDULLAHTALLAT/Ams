<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * تقييم المدرب للاعب.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class Evaluation extends Model
{
    protected $fillable = ['player_id', 'evaluated_at', 'title', 'rating', 'strengths', 'improvements', 'next_focus'];

    protected $casts = ['evaluated_at' => 'date'];

    public function player() { return $this->belongsTo(Player::class); }
}
