<?php

use App\Controller\{
    AnimalController,
    EspecieController,
    InicialController
};

$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch($url)
{
    case '/':
        InicialController::index();
    break;

    case '/index':
        AnimalController::index();
    break;

    case '/animal/cadastrar':
        AnimalController::cadastrar();
    break;

    case '/animal/delete':
        AnimalController::delete();
    break;

    case '/especies':
        EspecieController::index();
    break;

    case '/especie/cadastrar':
        EspecieController::cadastrar();
    break;

    case '/especie/delete':
        EspecieController::delete();
    break;

}