<?php

require_once 'modelo/pelicula.php';
require_once 'modelo/actor.php';

$a = new Pelicula();

$a->Nombre = 'Cape Fear';
$a->Genero = 'Thriller';
$a->Duracion = '2 horas';


$a->MostrarPelicula();

$b = new Actor();

$b->Nombre = 'Robert';
$b->Apellido = 'De Niro';
$b->Edad = '82 Años';


$b->MostrarActor();
