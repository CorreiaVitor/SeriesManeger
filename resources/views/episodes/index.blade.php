<x-layout title="Episódios" message="{{ $message }}">
    <form method="post">
        @csrf
        <ul class="list-group mb-3">
            @foreach ($episodes as $episode)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    Episódio {{ $episode->episode_number }}
                    <input type="checkbox" name="episodes[]" @if ($episode->watched) checked @endif
                        value="{{ $episode->id }}">
                </li>
            @endforeach

        </ul>
        <button class="btn btn-primary">Salvar</button>
    </form>
</x-layout>
