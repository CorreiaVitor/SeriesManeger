<?php

namespace App\Repositories;

use App\Http\Requests\SeriesFormRequest;
use App\Models\Episode;
use App\Models\Season;
use App\Models\Series;
use Illuminate\Support\Facades\DB;

class EloquentSeriesRepository implements SeriesRepository
{
    public function add(SeriesFormRequest $request) : Series
    {
        return DB::transaction(function () use ($request) {
            $series = Series::create($request->all());

            $seasons = [];
            for ($i = 1; $i <= $request->season_number; $i++) {
                $seasons[] = [
                    'series_id' => $series->id,
                    'season_number' => $i
                ];
            }

            Season::insert($seasons);

            $episodes = [];
            foreach ($series->seasons as $season) {
                for ($j = 1; $j <= $request->episode_number; $j++) {
                    $episodes[] = [
                        'seasons_id' => $season->id,
                        'episode_number' => $j
                    ];
                }
            }

            Episode::insert($episodes);

            return $series;
        });
    }
}
