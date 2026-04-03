<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\Season;
use Illuminate\Http\Request;


class EpisodesController extends Controller
{
    public function index(Season $season)
    {
        return view(
            'episodes.index',
            [
                'episodes' => $season->episodes,
                'message' => session('message')
            ],
        );
    }

    public function update(Request $request, Season $season)
    {
        $watchedEpisodes = $request->episodes ?? [];

        $season->episodes()->update(['watched' => 0]);

        $data = $season->episodes()
            ->whereIn('id', $watchedEpisodes)
            ->update(['watched' => 1]);



        // dd(['watched' => $watched]);
        // $watched = [];
        // $season->episodes->each(function (Episode $episode) use ($watchedEpisodes) {
        //     // $watched[] = $episode->watched = in_array($episode->id, $watchedEpisodes);
        //     dump($episode->watched = in_array($episode->id, $watchedEpisodes));
        //     // dump($episode->id);
        // });

        // dd($watched);

        // $season->push();

        return to_route('episodes', $season->id)->with('message', "Total de episódios assistidos são $data");
    }
}
