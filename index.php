<?php

require_once __DIR__ . "/app/core/Router.php";
session_start();
$router = new Router();

//client
$router->get('/','HomeController@home');
$router->get('/coachs','CoachController@getAllCoaches');


$router->get('/login','AuthController@login');
$router->get('/register','AuthController@register');
$router->get('/logout','AuthController@logout');
$router->post('/login','AuthController@login');
$router->post('/register','AuthController@register');


//coach 
$router->get('/profile','CoachController@showProfile');
$router->post('/profile','CoachController@saveProfile');


$router->get('/profile','CoachController@saveProfile');









$router->dispatch();