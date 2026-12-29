<?php

/** @var \Laravel\Lumen\Routing\Router $router */

// Halaman awal: arahkan ke daftar data
$router->get('/', function () {
    return \App\Support\Web::redirect('/employees');
});

// Login
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');

// Semua halaman di bawah ini wajib login
$router->group(['middleware' => 'auth.session'], function () use ($router) {
    $router->post('/logout', 'AuthController@logout');

    $router->get('/employees', 'EmployeeController@index');
    $router->get('/employees/create', 'EmployeeController@create');
    $router->post('/employees', 'EmployeeController@store');
    $router->get('/employees/{id:[0-9]+}', 'EmployeeController@show');
    $router->get('/employees/{id:[0-9]+}/edit', 'EmployeeController@edit');
    $router->post('/employees/{id:[0-9]+}/update', 'EmployeeController@update');
    $router->post('/employees/{id:[0-9]+}/delete', 'EmployeeController@destroy');
});
