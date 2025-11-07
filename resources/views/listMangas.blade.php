@extends('layouts.master')
@section('content')
<h1></h1>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Couverture</th>
            <th>Titre</th>
            <th>Genre</th>
            <th>Dessinateur</th>
            <th>Scénariste</th>
            <th>Prix</th>
            <th>Modifier<i class="bi bi-pencil"></i></th>
            <th>Supprimer<i class="bi bi-trash"></i></th>
        </tr>
        </thead>

        <tbody>
            @foreach($mangas as $manga)
            <tr>
                <td><img class="img-thumbnail" src="{{ asset('assets/images/'.$manga->couverture) }}" alt="{{ $manga->titre }}"/></td>
                <td>{{$manga->titre}}</td>
                <td>{{$manga->lib_genre}}</td>
                <td>{{$manga->nom_dessinateur}}</td>
                <td>{{$manga->nom_scenariste}}</td>
                <td>{{$manga->prix}}</td>
                <td>
                    <a href="{{route('editManga',$manga->id_manga)}}"><i class="bi bi-pencil"></i></a>
                </td>
                <td>
                    <a onclick="return confirm('Supprimer ce manga ?')"
                       href="{{route('removeManga',$manga->id_manga)}}"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
