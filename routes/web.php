<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/wisatas', function () use ($router) {
    return $router->app->version();
});

$router->group(['prefix' => 'api/wisatas'], function() use ($router) {
    $router->get('/', 'WisataController@index');
    $router->post('/', 'WisataController@store');
    $router->post('/delete/{id}', 'WisataController@destroy');
});