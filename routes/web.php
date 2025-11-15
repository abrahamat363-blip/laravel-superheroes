use App\Http\Controllers\SuperheroController;

Route::get('/', [SuperheroController::class, 'index']);
Route::resource('superheroes', SuperheroController::class);


Route::get('superheroes/trashed', [SuperheroController::class, 'trashed'])->name('superheroes.trashed');
Route::post('superheroes/{id}/restore', [SuperheroController::class, 'restore'])->name('superheroes.restore');
