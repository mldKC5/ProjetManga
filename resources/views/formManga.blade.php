@extends("layouts.master")

@section('content')
    <form method="POST" action="{{ route('validManga') }}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <h1>@if ($manga->id_manga)Fiche @else Ajout @endif d'un manga</h1>
        @if ($manga->id_manga)
            <input type="hidden" name="id" value="{{ $manga->id_manga }}">
        @endif


        <div class="col-md-12 card card-body bg-light">
            <div class="form-group">
                <label class="col-md-3">Titre : </label>
                <div class="col-md-6">
                    <input type="text" name="titre" value="{{$manga->titre}}" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Genre : </label>
                <div class="col-md-6">
                   <select class="form-select" name="genre">
                       <option value="" disabled selected>Sélectionnez un genre</option>

                       @foreach($genres as $genre)
                           <option value="{{ $genre->id_genre }}" @if($manga->id_genre == $genre->id_genre) selected @endif>
                               {{$genre->lib_genre }}
                           </option>
                       @endforeach

                   </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-md-3">Dessinateur : </label>
                <div class="col-md-6">
                    <select class="form-select" name="dess">
                        <option value="" disabled selected>Sélectionnez un dessinateur</option>
                        @foreach($dessinateurs as $dessinateur)
                            <option value="{{ $dessinateur->id_dessinateur }}" @if($manga->id_genre == $dessinateur->id_dessinateur) selected @endif>
                                {{$dessinateur->nom_dessinateur." ". $dessinateur->prenom_dessinateur}}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-md-3">Scénaristes : </label>
                <div class="col-md-6">
                    <select class="form-select" name="scen">
                        <option value="" disabled selected>Sélectionnez un scénariste</option>
                        @foreach($scenaristes as $scenariste)
                            <option value="{{ $scenariste->id_scenariste }}" @if($manga->id_genre == $scenariste->id_scenariste) selected @endif>
                                {{$scenariste->nom_scenariste." ". $scenariste->prenom_scenariste}}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-md-3">Prix : </label>
                <div class="col-md-3">
                    <input type="number" step="0.01" name="prix" value="{{$manga->prix}}" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label class="col-md-3">Couverture : </label>
                <div class="col-md-6">
                    <input type="hidden" name="MAX_FILE_SIZE" value="204800">
                    <input type="file" accept="image/*" name="couv" class="form-control">
                </div>
            </div>
            <br>
            <div class="form-group">
                <div class="col-md-12 col-md-offset-3">
                    <button type="submit" class="btn btn-primary">
                        Valider
                    </button>
                    <button type="button" class="btn btn-secondary"
                            onclick="if (confirm('Annuler la saisie ?')) window.location='{{ url('/') }}'; ">
                        Annuler
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
