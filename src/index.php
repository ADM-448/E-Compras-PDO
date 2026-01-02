<?php
// Configurações iniciais
require_once "classes/Database.php";
require_once "classes/Controlador.php";

$controlador = new Controlador();

// Captura a rota (arquivo e método) via GET, com valores padrão
$arquivo = $_GET['arquivo'] ?? 'Controlador';
$metodo  = $_GET['metodo'] ?? 'index';

// Executa a lógica solicitada
if (method_exists($controlador, $metodo)) {
    $controlador->$metodo();
} else {
    // Caso o método não exista, volta para a home
    $controlador->index();
}