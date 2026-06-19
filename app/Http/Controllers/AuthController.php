<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\Motdepasse;
use App\Exports\UserExport;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AuthController extends Controller
{

    // Affiche le formulaire de connexion
    public function login()
    {
        // Vérifie si l'utilisateur est déjà connecté
        if (Auth::check()) {
            // Redirige l'utilisateur vers la page d'administration s'il est déjà connecté
            return redirect()->route('admin');
        }
        // Sinon, affiche le formulaire de connexion
        return view('security.login');
    }




    // Gère la soumission du formulaire de connexion
    public function dologin(LoginRequest $request)
    {
        $credentials = $request->validated();

        // Tente de connecter l'utilisateur avec les informations fournies
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            // Redirige l'utilisateur vers la page précédemment demandée ou vers la page d'administration
            return redirect()->intended(route('admin'));
        }

        // Si l'authentification échoue, redirige l'utilisateur vers la page de connexion avec des erreurs
        return redirect()->route('auth.login')->withErrors([
            'email' => 'Email invalide',
            'password' => 'Mot de passe incorrect',
        ])->withInput($request->only('email', 'remember'));
    }

    // Déconnecte l'utilisateur
    public function logout(Request $request)
    {
        Auth::logout();
        // Invalide la session et régénère le token CSRF pour éviter les attaques CSRF
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        // Redirige l'utilisateur vers la page de connexion après la déconnexion
        return redirect()->route('auth.login');
    }


    //rgister
    public function register()
    {
        return view('security.register');
    }

    public function registerPage(Request $request)
    {

        $type = $request->type;
        $search = $request->search;
        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';

        $query = User::query();
        if ($type) {
            if ($type === 'superadmin') {
                $query->where('is_admin', true);
            } elseif ($type === 'admin') {
                $query->where('is_admin', false);
            }
        }
        if ($search) {
            $query->orwhere('email', $search)
                ->orwhere('name', $search)
                ->orwhere('id', $search);
        }
        // Application du tri
        $query->orderBy($sort, $direction);

        // Ajout de la logique d'exportation en Excel
        if ($request->has('export')) {
            $users = $query->get();
            return $this->ExportUser($users);
        }
        $users = $query->paginate(10);
        return view('security.listeUser', compact('users', 'direction', 'sort'));
    }

    //export excel
    private function ExportUser($regions)
    {
        // Créer une nouvelle instance de l'exportateur Excel
        $export = new UserExport($regions);

        // Définir le nom du fichier Excel
        $fileName = 'User.xlsx';

        // Télécharger le fichier Excel
        return Excel::download($export, $fileName);
    }

    //post register
    public function postRegister(Request $request)
    {
        try {
            $user = new User();

            $user->name  = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->save();

            return redirect()->route('list.register');
        } catch (\Throwable $th) {
            session()->flash('error', 'le nom existe dans liste utilisateur');
            return redirect()->back();
        }
    }


    //modifer
    public function show(User $user, $id)
    {
        try {
            //decripter id
            $decryptedId = Crypt::decrypt($id);
            //rehcerche l'id
            $user = User::find($decryptedId);
            //returner le données
            return view('security.modify', compact('user'));
        } catch (ModelNotFoundException $e) {
            echo $e->getMessage();
        }
    }



    /**
     * Update the specified resource in storage.
     */
    public function updateLogin(Request $request, $id)
    {
        try {
            // Validez les données entrantes selon les règles définies dans la classe PaysRequest

            //checkbox
            $admin = $request->has('admin') ? 1 : 0;

            //Decrypter l'ID
            $decryptedId = Crypt::decrypt($id);
            $user = User::findOrFail($decryptedId);
            $user->update([
                'is_admin' => $admin,
            ]);

            return redirect()->route('list.register');
        } catch (\Throwable $th) {
            echo $th->getMessage();
            session()->flash('error', 'Une erreur s\'est produite lors de la mise à jour de la pays.');
            return redirect()->back();
        }
    }


    //suprumer un user
    public function destroy(User $user, $id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();
            return redirect()->route('list.register')->with('success', 'utilisateur supprimée avec succès');
        } catch (\Throwable $th) {
            session()->flash('error', 'Ube erreur se produite verifier le');
            return redirect()->back();
        }
    }


    /**
     * ouvrir fenetre reinitilaiser
     */
    public function pageReinitialiser(Request $request)
    {
        $id = $request->id;
        return view('security.motdepasse', compact('id'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function Reinitiliser(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);
            $user->update([
                'password' => Hash::make($request->nouveau)
            ]);
            return redirect()->route('auth.login');
        } catch (\Throwable $th) {
            echo $th->getMessage();
            // session()->flash('error', 'Une erreur s\'est produite lors de la mise à jour.');
            // return redirect()->back();
        }
    }


    /**
     * Rercherche email
     */
    public function rechercheEmail(Request $request)
    {
        try {
            $email = $request->get('email2');
            $recherche = User::where('email', $email)->first();
            if ($recherche) {
                Mail::to($email)->send(new Motdepasse($recherche));
                session()->flash('success', 'Veuillez ouvir votre email pour continuer');
                return redirect()->route('auth.login');
            } else {
                session()->flash('error', 'Email n\'existe pas');
                return redirect()->route('auth.login');
            }
        } catch (\Throwable $th) {
            session()->flash('error', $th->getMessage());
            return redirect()->route('auth.login');
        }
    }



    public function error403(){
        return view('pageErreur.index');
    }
}
