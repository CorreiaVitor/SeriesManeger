<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Season extends Model
{
    use HasFactory;

    protected $fillable = ['season_number', 'series_id'];
    public $timestamps = false;

    public function series()
    {
        return $this->belongsTo(Series::class, 'series_id');
    }

    public function episodes()
    {
        return $this->hasMany(Episode::class, 'seasons_id');
    }

    public function numberOfWatchedEpisode()
    {
        return $this->episodes
            ->filter(fn($episode) => $episode->watched)
            ->count();
    }
}
