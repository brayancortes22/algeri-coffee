<?php
    $directorio = "actualizados";
    $archivo = $directorio . basename($_FILES["file"]["name"]);
    $tipoarchivo = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
    
        //validar imagen
    $imagevalida = getimagesize($_FILES["file"]["tmp_name"]);

    if($imagevalida != false){
        //validar tamaño
        // $size = $_FILES["file"]["size"];
        // if($size > 800000){
        //     echo "Archivo muy grande, debe ser menor a 800kb";
        // }else{
            //validar tipo imagen
            if($tipoarchivo == "jpg" || $tipoarchivo == "jpeg"){
                //valida archivo correctamente
                if(move_uploaded_file($_FILES["file"]["tmp_name"], $archivo)){
                    echo"Archivo cargado correctamente";
                }else{
                    echo"Error al cargar archivo";
                }
            }else{
                echo"Solo se admiten archivos jpg/jpeg";
            }
        // }
    }else{
        echo"El archivo no es una imagen";
    }