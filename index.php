<?php
require __DIR__ . "/vendor/autoload.php";
use Controllers\criaturaController;
use Views\VistaCriatura;

$vista = new VistaCriatura();
$controller = new criaturaController($vista);

$controller -> demostrar();