<?php

$router->get('/', 'FruitController@index');

$router->get('/show', 'FruitController@show');

$router->get('/create', 'FruitController@create');
$router->post('/store', 'FruitController@store');

$router->get('/edit', 'FruitController@edit');
$router->post('/update', 'FruitController@update');

$router->post('/delete', 'FruitController@destroy');