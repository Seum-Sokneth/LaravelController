
<?php

// use App\Services\Data;
// use Illuminate\Support\Facades\Route;

// Route::get('/contacts', function () {
//     $data = Data::$contacts_data;
//     $companies_data = Data::$companies_data;

//     return view('contacts.index', compact('data', 'companies_data'));
// })->name('contacts.index');

// Route::get('/contacts/create', function () {
//     return view('contacts.create');
// })->name('contacts.create');

// Route::get('/contacts/{id}', function ($id) {
//     $contactsData = Data::$contacts_data;

//     abort_if(!isset($contactsData[$id]), 404, 'Contact not found.');

//     $data = $contactsData[$id];

//     return view('contacts.show', compact('data'));
// })->name('contacts.show');

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('contacts', ContactController::class)
    ->only(['index', 'create', 'show'])
    ->parameters(['contacts' => 'id']);

Route::apiResource('companies', CompanyController::class)
    ->only(['index', 'show'])
    ->parameters(['companies' => 'id']);
