<?php

use app\controllers\CreditoController;
use lib\Route;
use app\controllers\HomeController;

//Route::get("/", function () {
//    echo "RUTA RAIZ";
//});

//Route::get("/inicio", function () {
//    echo "Inicio";
//});

Route::get("/Home", [HomeController::class, "index"]);

Route::get("/", function() {
    $controller = new HomeController();
    return $controller->view("HomeView");
});

Route::get("/credito", function() {
    $controller = new CreditoController();
    return $controller->index();
});

Route::post("/credito/calculo", function() {
    $controller = new CreditoController();
    return $controller->calculo();
});

Route::dispatch();
?>