 <form action="{{ $action }}" method="post">
        @csrf
        <div class="row mb-3">
            <div class="col-6">
                <label class="form-label" for="series">Série</label>
                <input class="form-control" type="text" name="series_name" id="series" value="{{ $update == true ? $nome : old('series_name') }}"
                    placeholder="Digite o nome da série" autofocus>
            </div>
            <div class="col-3">
                <label class="form-label" for="series">Temporadas</label>
                <input class="form-control" type="text" name="season_number" id="seasons" value="{{ $update == true ? $seasons : old('season_number') }}"
                    placeholder="Digite as temporadas.." autofocus>
            </div>
            <div class="col-3">
                <label class="form-label" for="series">Episódios</label>
                <input class="form-control" type="text" name="episode_number" id="episodes" value="{{ $update == true ? $episodes : old('episode_number') }}" placeholder="Digite os eps..."
                    autofocus>
            </div>
        </div>
        <button class="btn btn-success">{{ $update ? 'Editar' : 'Adicionar' }}</button>
    </form>