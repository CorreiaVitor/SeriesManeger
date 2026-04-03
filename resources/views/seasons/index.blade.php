<x-layout title="Temporadas de '{{ $series->series_name }}'">
    <ul class="list-group mb-3">
        @foreach ($seasons as $season)
            <li class="list-group-item d-flex justify-content-between align-items-center">
               <a href="{{ route('episodes', $season->id) }}"> Temporada {{ $season->season_number}}</a>
                <span class="badge bg-primary">{{ $season->numberOfWatchedEpisode() }} / {{$season->episodes->count()}} episódios</span>
            </li>
        @endforeach

    </ul>
    <a class="btn btn-primary" href="{{ route('series.index') }}">Voltar</a>
</x-layout>
