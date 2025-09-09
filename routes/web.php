
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/moha', function () {
    $mohas = [
        ["name" => "mohamed", "skill"=> 75, "id" => "1"],
        ["name" => "muheim", "skill" => 80, "id" => "2"],
    ];
  return view('moha.index',['greeting'=> 'hi moha', "mohas" =>$mohas]);
});

route :: get('/hello', function(){
    return view('hello.hi' ,['greeting'=> 'hi mosomali']);
});

Route::get('/moha/{id}', function ($id) {
  return view('moha.show',["id" =>$id]);
});