<?php
namespace App\Modelo;

class SanitizarEntrada {
    
    public static function TipoTitulo($cadena) {
        return ucfirst($cadena);
    }

    public static function limpiarCadena($cadena) {
        return strip_tags($cadena);
    }

    public static function limpiarXSS($cadena) {
        return htmlspecialchars($cadena, ENT_QUOTES, 'UTF-8');
    }

    public static function ValidarEntero($variableEntera) {
        $variableEntera = trim($variableEntera);
        return (is_numeric($variableEntera) && ($variableEntera > 0)) ? $variableEntera : 0;
    }
}