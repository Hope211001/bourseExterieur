<?php


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaysController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PieceController;
use App\Http\Controllers\SerieController;
use App\Http\Controllers\BourseController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\ProvinceController;
use App\Http\Controllers\BachelierController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\FormulaireController;
use App\Http\Controllers\ImpressionController;
use App\Http\Controllers\ValidationController;
use App\Http\Controllers\ConfirmationController;
use App\Http\Controllers\ResultatConfirmerController;
use App\Http\Controllers\PosteUniversitaireController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


//home
Route::prefix("/")->group(function () {
    Route::get('/', [AdminController::class, 'client'])->name('client');
    Route::get('/formulaire', [AdminController::class, 'formulaire'])->name('formulaire');
    Route::get('/ficheJaune', [AdminController::class, 'ficheJaune'])->name('ficheJaune.offre');
    Route::get('/ficheRose', [AdminController::class, 'ficheRose'])->name('ficheRose.offre');
    Route::get('/listePays', [AdminController::class, 'listepays'])->name('listePays');
    Route::get('/ToutOffre', [AdminController::class, 'offre'])->name('offre');
    Route::get('/contact', [AdminController::class, 'contact'])->name('contact');
    Route::get('/voir_plus', [AdminController::class, 'btn_voir_plus_jaune'])->name('voir.plus');
});

Route::get('/erreur', [AuthController::class, 'error403'])->name('error.403');


//formulaire
Route::prefix("/formulaire")->group(function () {
    Route::get("/bachelier", [FormulaireController::class, 'formulaireBachelier'])->name('formulaire.bachelier');
    Route::get("/universitaire", [FormulaireController::class, 'formulaireUniversitaire'])->name('formulaire.universitaire');
    Route::post("/bachelierStore", [FormulaireController::class, 'bachelierStore'])->name('bachelier.store');
    Route::post("/universitaireStore", [FormulaireController::class, 'universitaireStore'])->name('universitaire.store');
    Route::get("/bachelierErreur", [FormulaireController::class, 'bachelierErreur'])->name('bachelier.erreur');
    Route::get('/seulBourse/{id}', [FormulaireController::class, 'seulBourse'])->name('seul.bourse');
});

//login
Route::prefix("/admin")->group(function () {
    Route::get('/', [AuthController::class, 'login'])->name('auth.login')->middleware('auth.login');
    Route::post('/', [AuthController::class, 'dologin'])->name('dologin');
});


//middleware
Route::middleware('auth')->group(function () {
    // Routes protégées par le middleware 'auth'
    Route::prefix("/admin")->group(function () {
        Route::delete('/logout', [AuthController::class, 'logout'])->name('auth.logout');
        Route::get('/nouveuUser', [AuthController::class, 'register'])->name('auth.register');
        Route::post('/register', [AuthController::class, 'postRegister'])->name('post.register');
        Route::get('/register', [AuthController::class, 'registerPage'])->name('list.register');
        Route::get('/show/{id}', [AuthController::class, 'show'])->name('show.update');
        Route::put('/update/{id}', [AuthController::class, 'updateLogin'])->name('update.register');
        Route::delete("/destroy{id}", [AuthController::class, 'destroy'])->name('user.destroy');
        Route::put("/Reinitiliser{id}", [AuthController::class, 'Reinitiliser'])->name('user.reinitiliser');
        Route::get("/pageReinitialiser", [AuthController::class, 'pageReinitialiser'])->name('pageReinitialiser');
        Route::get("/rechercheEmail", [AuthController::class, 'rechercheEmail'])->name('user.rechercheEmail');
    });

    //dashboard
    Route::prefix("/admin")->group(function () {
        Route::get('/dashbord', [AdminController::class, 'dashbord'])->name('admin');
    });

    //BOURSE
    Route::prefix("/bourse")->group(function () {
        Route::get("/index", [BourseController::class, 'index'])->name('bourse.index')->middleware('auth');
        Route::get("/search", [BourseController::class, 'search'])->name('bourse.search')->middleware('auth');
        Route::get("/show{id}", [BourseController::class, 'show'])->name('bourse.show')->middleware('auth');
        Route::put("/update{id}", [BourseController::class, 'update'])->name('bourse.update')->middleware('auth');
        Route::delete("/destroy{id}", [BourseController::class, 'destroy'])->name('bourse.destroy')->middleware('auth');
        Route::post("/store", [BourseController::class, 'store'])->name('bourse.store')->middleware('auth');
        Route::get("/new", [BourseController::class, 'new'])->name('bourse.new')->middleware('auth');
        Route::get("/detail/{id}", [BourseController::class, 'detail'])->name('bourse.detail')->middleware('auth');
        Route::get("/archive", [BourseController::class, 'archive'])->name('bourse.archive')->middleware('auth');
        Route::get("/restaurer/{id}", [BourseController::class, 'restaurer'])->name('bourse.restaurer')->middleware('auth');
    });


    //region
    Route::prefix("/region")->group(function () {
        Route::get("/index", [ProvinceController::class, 'index'])->name('region.index');
        Route::post("/store", [ProvinceController::class, 'store'])->name('region.store');
        Route::get("/new", [ProvinceController::class, 'new'])->name('region.new');
        Route::get("/show/{id}", [ProvinceController::class, 'show'])->name('region.show');
        Route::put("/update/{id}", [ProvinceController::class, 'update'])->name('region.update');
        Route::delete("/destroy/{id}", [ProvinceController::class, 'destroy'])->name('region.destroy');
        Route::get("/archive", [ProvinceController::class, 'archive'])->name('region.archive');
        Route::get("/restaurer/{id}", [ProvinceController::class, 'restaurer'])->name('region.restaurer');
    });

    //pays
    Route::prefix("/pays")->group(function () {
        Route::get("/index", [PaysController::class, 'index'])->name('pays.index');
        Route::post("/store", [PaysController::class, 'store'])->name('pays.store');
        Route::get("/new", [PaysController::class, 'new'])->name('pays.new');
        Route::get("/show/{id}", [PaysController::class, 'show'])->name('pays.show');
        Route::put("/update/{id}", [PaysController::class, 'update'])->name('pays.update');
        Route::delete("/destroy/{id}", [PaysController::class, 'destroy'])->name('pays.destroy');
        Route::get("/archive", [PaysController::class, 'archive'])->name('pays.archive');
        Route::get("/restaurer/{id}", [PaysController::class, 'restaurer'])->name('pays.restaurer');
    });

    //serie
    Route::prefix("/serie")->group(function () {
        Route::get("/index", [SerieController::class, 'index'])->name('serie.index');
        Route::get("/search", [SerieController::class, 'search'])->name('serie.search');
        Route::post("/store", [SerieController::class, 'store'])->name('serie.store');
        Route::get("/new", [SerieController::class, 'new'])->name('serie.new');
        Route::get("/show/{id}", [SerieController::class, 'show'])->name('serie.show');
        Route::put("/update/{id}", [SerieController::class, 'update'])->name('serie.update');
        Route::delete("/destroy/{id}", [SerieController::class, 'destroy'])->name('serie.destroy');
        Route::get("/archive", [SerieController::class, 'archive'])->name('serie.archive');
        Route::get("/restaurer/{id}", [SerieController::class, 'restaurer'])->name('serie.restaurer');
    });

    //formation
    Route::prefix("/formation")->group(function () {
        Route::get("/universitaire/{id}", [FormationController::class, 'showUniversitaire'])->name('universitaire.formation');
        Route::get("/bachelier/{id}", [FormationController::class, 'showBachelier'])->name('bachelier.formation');
    });

    //piece
    Route::prefix("/piece")->group(function () {
        Route::get("/bachelier/{id}", [PieceController::class, 'showBachelier'])->name('bachelier.piece');
        Route::get("/universitaire/{id}", [PieceController::class, 'showUniversitaire'])->name('universitaire.piece');
    });

    //verification bachelier
    Route::prefix("/Verification-Bachelier")->group(function () {
        Route::get("/index", [BachelierController::class, 'indexVerifierBachelier'])->name('verifier.bachelier.index');
        Route::get("/show/{id}", [BachelierController::class, 'showVerifierBachelier'])->name('verifier.bachelier.show');
        Route::put("/update/{id}", [BachelierController::class, 'updateVerifierBachelier'])->name('verifier.bachelier.update');
        Route::get("/search", [BachelierController::class, 'searchVerifieJaune'])->name('search.jaune');
    });

    //Validation Bachelier simple
    Route::prefix("/validation-bachelier")->group(function () {
        Route::get("/index", [ValidationController::class, 'indexBachelier'])->name('valider.bachelier.index');
        Route::put("/update/{id}/{id2}", [ValidationController::class, 'updateValiderBachelier'])->name('valider.bachelier.update');
        Route::get("/show/{id}/{id2}", [ValidationController::class, 'showValiderBachelier'])->name('valider.bachelier.show');
        Route::get("/search", [ValidationController::class, 'searchValideJaune'])->name('search.valide.jaune');
    });

    //verification universitaire
    Route::prefix("/Verification-Universitaire")->group(function () {
        Route::get("/index", [PosteUniversitaireController::class, 'indexVerifierUniversitaire'])->name('verifier.universitaire.index');
        Route::get("/show/{id}", [PosteUniversitaireController::class, 'showVerifierUniversitaire'])->name('verifier.universitaire.show');
        Route::put("/update/{id}", [PosteUniversitaireController::class, 'updateVerifierUniversitaire'])->name('verifier.universitaire.update');
        Route::get("/search", [PosteUniversitaireController::class, 'searchVerifieRose'])->name('search.rose');
    });

    //Validation Univeristaire simple
    Route::prefix("/validation-universitaire")->group(function () {
        Route::get("/index", [ValidationController::class, 'indexUniversitaire'])->name('valider.universitaire.index');
        Route::put("/update/{id}/{id2}", [ValidationController::class, 'updateValiderUniversitaire'])->name('valider.universitaire.update');
        Route::get("/show/{id}/{id2}", [ValidationController::class, 'showValiderUniversitaire'])->name('valider.universitaire.show');
        Route::get("/search", [ValidationController::class, 'searchValideRose'])->name('search.valide.rose');
    });

    Route::middleware('admin')->group(function () {
        //confirmation bachelier
        Route::prefix("/Confirmation-bachelier")->group(function () {
            Route::get("/index", [ConfirmationController::class, 'bachelier'])->name('confirmer.bachelier.index');
            Route::get("/show/{id}", [ConfirmationController::class, 'showConfirmerBachelier'])->name('confirmer.bachelier.show');
            Route::put("/update/{id}", [ConfirmationController::class, 'updateConfirmerBachelier'])->name('confirmer.bachelier.update');
            Route::get("/search", [ConfirmationController::class, 'searchConfirmeJaune'])->name('search.confirme.jaune');
        });

        //confirmations universitaire
        Route::prefix("/Confirmation-universitaire")->group(function () {
            Route::get("/index", [ConfirmationController::class, 'universitaire'])->name('confirmer.universitaire.index');
            Route::get("/show/{id}", [ConfirmationController::class, 'showConfirmerUniversitaire'])->name('confirmer.universitaire.show');
            Route::put("/update/{id}", [ConfirmationController::class, 'updateConfirmerUniversitaire'])->name('confirmer.universitaire.update');
            Route::get("/search", [ConfirmationController::class, 'searchConfirmeRose'])->name('search.confirme.rose');
        });
    });

    //list candidat confimer
    Route::prefix("/list-confirmer")->group(function () {
        Route::get("/jaune", [ResultatConfirmerController::class, 'bachelier'])->name('list.confirmer');
        Route::get("/rose", [ResultatConfirmerController::class, 'universitaire'])->name('list.confirmer2');
        Route::get("/search-jaune", [ResultatConfirmerController::class, 'searchResultatJaune'])->name('search.resultat.jaune');
        Route::get("/search-rose", [ResultatConfirmerController::class, 'searchResultatRose'])->name('search.resultat.rose');
    });

    //voir tout le information dans le demande fa fa-eye
    Route::prefix("/demande")->group(function () {
        Route::get("/bachelier1/{id}", [BachelierController::class, 'DemandeBachelier'])->name('demande.bachelier.show'); //verification avec de bouton confirmer
        Route::get("/universitaire1/{id}", [PosteUniversitaireController::class, 'DemandeUniversitaire'])->name('demande.universitaire.show'); //verification avec de bouton confirmer
    });

    //demande
    Route::prefix("/demande")->group(function () {
        Route::get("/bachelier/{id}", [DemandeController::class, 'showBachelier'])->name('demande2.bachelier.show'); //validation ou confirmation sans le bouton confirmer
        Route::get("/universitaire/{id}", [DemandeController::class, 'showUniversitaire'])->name('demande2.universitaire.show'); ///validation ou confirmation sans le bouton confirmer
        Route::get("/valid_jaune/{id}", [DemandeController::class, 'showJaune'])->name('demande2.valid.jaune'); ///validation ou confirmation sans le bouton confirmer
        Route::get("/valid_rose/{id}", [DemandeController::class, 'showRose'])->name('demande2.valid.rose'); ///validation ou confirmation sans le bouton confirmer
        Route::get("/valid_jaune_show/{id}", [DemandeController::class, 'showValidPaysJaune'])->name('btn_valid.jaune'); ///validation ou confirmation avec le bouton confirmer
        Route::get("/valid_rose_show/{id}", [DemandeController::class, 'showValidPaysRose'])->name('btn_valid.rose'); ///validation ou confirmation avec le bouton confirmer
    });

    //archive
    Route::prefix("/archive")->group(function () {
        Route::get("/bachelier", [BachelierController::class, 'indexArchiveBachelier'])->name('bachelier.archive');
        Route::get("/universitaire", [PosteUniversitaireController::class, 'indexArchiveUniversitaire'])->name('universitaire.archive');
    });

    //impression
    Route::prefix("/imprimer")->group(function () {
        Route::get("/jaune/{id}", [ImpressionController::class, 'jaune'])->name('jaune.imprimer')->middleware('auth');
        Route::get("/rose/{id}", [ImpressionController::class, 'rose'])->name('rose.imprimer')->middleware('auth');
    });
});
