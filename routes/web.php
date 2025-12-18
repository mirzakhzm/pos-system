<?php

use App\Livewire\Counter;
use App\Livewire\Users;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/', function () {
//     return view('landing');
// });

Route::get('/users', function (){
    return view('users');
});

Route::get('/login', function (){
    return view('login');
});