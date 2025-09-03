<?php

require_once "Autor.php";
require_once "ImprimirAutor.php";
require_once "Revista.php";
require_once "Libro.php";

$autorElenaWhite = new Autor('Elena G. de White', 'Americana');
echo $autorElenaWhite->getInfo();

$autorKasperSchmikel = new Autor("kasper Schmikel", "Danes");
echo $autorKasperSchmikel->getInfo();

$autorMartinPalermo = new Autor('Martin Palermo', 'Argentino');
echo $autorMartinPalermo->getInfo();

$autorLuisSuarez = new Autor('Luis Suarez', 'Uruguayo');
echo $autorLuisSuarez->getInfo();

$imprimirAutor = new ImprimirAutor();
echo $imprimirAutor->getInfo($autorElenaWhite);

$revistaCaptainAmerica = new Revista('Captain America', 2007, $autorKasperSchmikel, 'Anual');
$revistaTheFlash = new Revista('The Flash', 2000, $autorMartinPalermo, 'Anual');

$libroPrimerosEscritos = new Libro('Primeros Escritos', 1882, $autorElenaWhite);
$libroHarryPotter = new Libro('Harry Potter', 2000, $autorLuisSuarez);

$publicables = [$revistaCaptainAmerica, $revistaTheFlash, $libroPrimerosEscritos, $libroHarryPotter];

foreach ($publicables as $item) {
    echo $item->getInfo() . "\n\n";
}