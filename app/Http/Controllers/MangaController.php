<?php

namespace App\Http\Controllers;
use App\Providers\MangaService;
use App\Providers\ScenaristeService;
use Exception;
use Illuminate\Database\QueryException;
use App\Exceptions\UserException;
use App\Models\Manga;
use App\Providers\GenreService;
use App\Models\Dessinateur;
use App\Providers\DessinateurService;
use Illuminate\Http\Request;

class MangaController extends Controller
{
    public function listMangas(){
        try {
            $service = new MangaService();
            $mangas = $service->getListMangas();
            foreach ($mangas as $manga) {
                if(!file_exists('assets\\images\\'.$manga->couverture)){
                    $manga->couverture='erreur.png';
                }
            }
            return view('listMangas', compact('mangas'));
        }catch (Exception $exception){
            return view('error', compact('exception'));
        }
    }

    public function addManga(){
        try{
            $service = new GenreService();
            $genres = $service->getListGenres();
            $service = new DessinateurService();
            $dessinateurs= $service->getListDessinateur();
            $service = new ScenaristeService();
            $scenaristes = $service->getListScenariste();
            $manga = new Manga();
            return view('formManga', compact('genres','dessinateurs','scenaristes','manga'));
        } catch (Exception $exception){
            return view('error', compact('exception'));
        }
    }

    public function validManga(Request $request){
        try {
            $service = new MangaService();
            $id = $request->input('id');
            if ($id) {

                $manga = $service-> getManga($id);
            }else{
                $manga = new Manga();
            }
            $manga->titre=$request->input('titre');
            $manga->id_genre=$request->input('genre');
            $manga->id_dessinateur=$request->input('dess');
            $manga->id_scenariste=$request->input('scen');
            $manga->prix=$request->input('prix');

            $couv = $request->file('couv');
            if($couv){
                $manga->couverture = $couv->getClientOriginalName();
                $couv->move(public_path().'\assets\images', $manga->couverture);
            }
            $service->saveManga($manga);
            return redirect(route('listMangas'));
        }catch (Exception $exception){
            return view('error', compact('exception'));
        }
    }

    public function editManga($id)
    {
        try {
        $serviceG = new GenreService();
        $genres = $serviceG->getListGenres();
        $serviceD = new DessinateurService();
        $dessinateurs = $serviceD->getListDessinateur();
        $serviceS = new ScenaristeService();
        $scenaristes = $serviceS->getListScenariste();
        $serviceM = new MangaService();
        $manga=$serviceM->getManga($id);
        return view('formManga', compact('genres','dessinateurs','scenaristes','manga'));
        }catch (Exception $exception){
            return view('error', compact('exception'));
        }
    }

    public function removeManga($id)
    {
        try {
            $service = new MangaService();
            $service->deleteManga($id);
            return redirect()->route('listMangas');
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    private function showManga(Manga $manga)
    {
        $serviceG = new GenreService();
        $genres = $serviceG->getListGenres();
        $serviceD = new DessinateurService();
        $dessinateurs = $serviceD->getListDessinateur();
        $serviceS = new ScenaristeService();
        $scenaristes = $serviceS->getListScenariste();
        return view('formManga', compact('manga','genres','dessinateurs','scenaristes'));
    }
}

