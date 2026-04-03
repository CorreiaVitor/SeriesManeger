<x-layout title="Séries" message="{{ $message }}">
   @auth
        <a href="{{ route('series.create') }}" class="btn btn-primary mb-3">Adicionar</a>
   @endauth
    <ul class="list-group">
        @foreach ($series as $serie)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                @auth<a href="{{ route('seasons', $serie->id) }}" class="link btn-link">@endauth
                    {{ $serie->series_name }}</a>

                @auth
                    <span class="d-flex gap-2">
                        <a href="{{ route('series.edit', $serie->id) }}" class="btn btn-warning">edit</a>

                        <form action="{{ route('series.destroy', $serie->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">x</button>
                        </form>
                    </span>
                @endauth
            </li>
        @endforeach
    </ul>
</x-layout>
