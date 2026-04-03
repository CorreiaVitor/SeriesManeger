<?php

namespace App\Http\Controllers;

use App\Http\Middleware\Authenticator;
use App\Http\Requests\SeriesFormRequest;
use App\Models\Series;
use App\Repositories\SeriesRepository;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SeriesController extends Controller
{ 

    public function __construct(private SeriesRepository $seriesRepository)
    {
        $this->middleware(Authenticator::class)->except('index');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // dump(Auth::user());
        $series = Series::query()->get();

        $message = $request->session()->get('success');

        return view('series.index')->with('series', $series)->with('message', $message);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('series.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SeriesFormRequest $request)
    {

        // $series = $this->seriesRepository->add($request);

        $series = $request;

        return to_route('series.index')->with('success', "Série {$series->series_name} cadastrada com sucesso");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $series = Series::find($id);
        $seasons = $series->load('seasons')->seasons;
        $episodes = $seasons[0]['episodes'];

        return view('series.edit')
            ->with('series', $series)
            ->with('seasons', $seasons)
            ->with('episodes', $episodes);

        // $series = DB::table('series')
        //     ->join('seasons', 'seasons.series_id', '=', 'series.id')
        //     ->select(
        //         'series_name as series', 'season_number as seasons',
        //     )->get();

        //     dd($series);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SeriesFormRequest $request, Series $series)
    {
        // $request->all();
        // dd($request->all());

        $series->fill($request->all());
        $series->save();

        return to_route('series.index')->with('success', 'Série Atualizada com sucesso');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Series $series)
    {
        $series->destroy($series->id);

        return to_route('series.index')->with('success', 'Série excluida com sucesso');
    }
}
