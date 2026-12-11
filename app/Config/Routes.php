<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'KidsController::dashboard');
$routes->get('dashboard', 'KidsController::dashboard');

$routes->get('karakter', 'KidsController::character');
$routes->get('avatar', 'KidsController::character');

$routes->get('room', 'KidsController::room');

$routes->get('games/coloring', 'GamesController::coloring');
$routes->get('games/puzzle', 'GamesController::puzzle');
$routes->get('games/quiz', 'GamesController::quiz');
$routes->get('games/waste', 'GamesController::waste');
