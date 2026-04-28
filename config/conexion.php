<?php 
    //scrip para crear una conexion con la BD
    
    // parametros requeridos para la conexion con la BD  
    
    //parametros BD local - constantes 
    define("USER","ddiaz"); // crea la constante USER con valor "root"
    define("PW","12345");
    define("HOST","localhost");
    define("BD","centro_medico");
    
    //parmetros BD remota (infinityfree)
    /*define("USER"),"if0_41712640");// crea la constante USER con valor "root"
    define("PW","eFnqeyToBrK");
    define("HOST","sql213.infinityfree.com");
    define("BD","if0_41712640_centro_medico");*/

    // conexion con la BD
    
    $conexion = mysqli_connect(HOST, USER, PW, BD);

    // Establecer conjunto de caracteres para el hosting 
    mysqli_set_charset($conexion,"utf8");

    // verificar la conexion con la BD

    if (!$conexion)
    {
        die("la conexion con la BD fallo: " + mysqli_error($conexion));
    }
    else 
    {
        die("conexion a la BD exitosa!");
    }
?>