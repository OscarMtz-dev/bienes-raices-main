<?php

function conectarBD():mysqli{
    $db = mysqli_connect('localhost', 'root','oscar', 'casas');

    if(!$db){
        echo "Error no se pudo conectar";
        exit;
    }

    return $db;
}