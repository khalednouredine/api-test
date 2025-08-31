<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('contacts.index'); // redirige vers contacts
});

// Ressource : ça génère toutes les routes CRUD (index, create, store, edit, update, destroy, show)
Route::resource('contacts', ContactController::class);
