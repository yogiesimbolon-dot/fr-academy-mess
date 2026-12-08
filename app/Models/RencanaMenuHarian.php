<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class RencanaMenuHarian extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function feedbackMasakans(): HasMany
    {
        return $this->hasMany(FeedbackMasakan::class, 'rencana_menu_harian_id');
    }

    public function pemotonganStoks(): HasMany
    {
        return $this->hasMany(PemotonganStok::class, 'rencana_menu_harian_id');
    }
}
