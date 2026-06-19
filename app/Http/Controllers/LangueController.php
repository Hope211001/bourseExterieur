<?php

namespace App\Http\Controllers;

use Trowable;
use App\Models\Langue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class LangueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try{
            $langues = Langue::all();
            return view('langues.index',compact('langues'));
        }catch(\Throwable $e){
            echo($e->getMessage());
        }
    }

    /**
     * Ouvrir le page enregistrement
     */
    public function new(){
        return view('langues.new');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'langues' => ['required', 'min:3', 'max:225']
        ]);
    
        try {
            Langue::create([
                'LANGUE' => $request['langues']
            ]);
            return redirect()->route('langues.index')->with('success', 'Langue ajoutée avec succès');
        } catch (\Throwable $th) {
            session()->flash('error2', 'Une erreur s\'est produite, veuillez vérifier le champ.');
            return redirect()->back();
        }
    }
    

    /**
     * Display the specified resource.
     */
    public function show(Langue $langue, $id)
    {
        try{
            // Décrypter l'ID
            $decryptedId = Crypt::decrypt($id);
            $langue = Langue::find($decryptedId);
            return view('langues.modify',compact('langue'));
        }catch(\Throwable $th){
            echo($th->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try{
            // Décrypter l'ID
            $decryptedId = Crypt::decrypt($id);
            $langue = Langue::find($decryptedId);
                $langue ->update([
                    'LANGUE' => $request['langues']
            ]);
            return redirect()->route('langues.index');
        }catch(\Throwable $th){
            session()->flash('error', 'Une erreur s\'est produite lors de la mise à jour de la langue.');
            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
            $langue = Langue::findOrFail($decryptedId);
            $langue->delete(); // Cela effectuera un softDelete
            return redirect()->route('langues.index')->with('success', 'Langue supprimée avec succès');
        } catch (\Throwable $th) {
            session()->flash('error', 'Une erreur s\'est produite lors de la suppression de la langue.');
            return redirect()->back();
        }
    }


    //recherche
    public function search(Request $request){
        try{
            $query = $request->input('recherche_langues');
            $langues = Langue::where('id',$query)
            ->orWhere('LANGUE','LIKE',"%$query%")
            ->get();
            return view('langues/index',compact('langues'));
        }catch(\Throwable $th){
            session()->flash('error', 'Une erreur s\'est produite lors de la mise à jour de la langue.');
            return redirect()->back();           
        };
    }


    
    /**
     * corbeille
     */
    public function archive(Langue $langues)
    {
        try {
            $langues = Langue::onlyTrashed()->get();
            return view('langues.archive',compact('langues'));
        } catch (\Throwable $th) {
            echo $th->getMessage();
            return redirect()->back();
        }
    }


    /**
     * restaurer
     */
    public function restaurer(Langue $langues, $id)
    {
        try {
            $decryptedId = Crypt::decrypt($id);
            $langues = Langue::withTrashed()->find($decryptedId);
            $langues->restore();
            return redirect()->route('langues.index');
        } catch (\Throwable $th) {
            echo $th->getMessage();
            return redirect()->back();
        }
    }
}
