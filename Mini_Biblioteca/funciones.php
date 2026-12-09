<?php

    function formatearPrecio (int $centimos): string{
        $centimos = $centimos/100;
        return number_format($centimos, 2, ",", ".");
    }

    function obtenerEstado (int $ejemplares): string{

        if($ejemplares === 0){
            return "No Disponible";
        };
        if($ejemplares <= 5){
            return "Pocas Unidades";
        };
        return "Disponible";
    }

        function obtenerEstadoClase (int $ejemplares): string{

        if($ejemplares === 0){
            return "agotado";
        };
        if($ejemplares <= 5){
            return "pocas";
        };
        return "disponible";
    }

    function escapar (string $texto): string{

        return (htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"));
    }
    
    function buscarLibroPorId(array $libros, int $id): ?array{

        foreach($libros as $libro){
            if($libro["id"] === $id){
                return $libro;
            }
        }
        return null;
    }