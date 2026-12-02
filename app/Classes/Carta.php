<?php

// Alias de la clase y su lugar
namespace App\Classes;

// por defecto es public
class Carta {

    public static function carta() : array {
        return [
            ["codigo"=>'A', "nombre" => "Cafe solo",        "precio" => 1.20],
            ["codigo"=>'B', "nombre" => "Cafe con leche",   "precio" => 1.50],
            ["codigo"=>'C', "nombre" => "Bocadillo",        "precio" => 2.80],
            ["codigo"=>'D', "nombre" => "Agua",             "precio" => 1.00]
        ];
    }

}
