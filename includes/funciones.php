<?php
    include("conexion.php");

    if(isset($_REQUEST['cargar'])){

        $nameImg=$_FILES['foto']['name'];
        $temp=$_FILES['foto']['tmp_name'];
        $folder='database';
        $url=$folder.'/'.$nameImg;
        move_uploaded_file($temp,"../$url");

        $query="INSERT INTO productos (id,nomProducto,valProducto,Description,Imagen) VALUES (NULL,'','','','$url');";
        $result = mysqli_query($link, $query);

        if (!$result) {
            die("Error en la consulta: " . mysqli_error($link));
        } else {
            echo "Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: 'Your work has been saved',
                showConfirmButton: false,
                timer: 1500
              })";  
            header ('Location: ../cargar.php');
        }
    }
    
    $sql = "SELECT * FROM productos WHERE id <= 15 ORDER BY RAND();";
    $query = mysqli_query($link,$sql);

    $datos1 = array();

    $numRows = mysqli_num_rows($query) - 1;

    while ($row=mysqli_fetch_assoc($query)) {

        $column = array();
        $column[] = $row["id"];
        $column[] = $row["nomProducto"];
        $column[] = $row["valProducto"];
        $column[] = $row["Description"];
        $column[] = $row["Imagen"];

        $datos1[] = $column;

    }

    $sql = "SELECT id,Imagen FROM productos WHERE id >= 16 ORDER BY RAND();";
    $query = mysqli_query($link,$sql);

    $datos2 = array();

    while ($row=mysqli_fetch_assoc($query)) {

        $column = array();
        $column[] = $row["id"];
        $column[] = $row["Imagen"];

        $datos2[] = $column;

    }

