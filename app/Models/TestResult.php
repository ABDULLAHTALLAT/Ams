<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * نتيجة اختبار بدني واحد.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class TestResult extends Model
{
    protected $fillable = ['player_id', 'test_key', 'value', 'tested_at'];

    protected $casts = ['tested_at' => 'date', 'value' => 'float'];

    public function player() { return $this->belongsTo(Player::class); }

    public function getDefinitionAttribute(): array
    {
        return config("ams.tests.{$this->test_key}", ['name' => $this->test_key, 'unit' => '', 'cat' => 'power', 'dir' => 1]);
    }
}
