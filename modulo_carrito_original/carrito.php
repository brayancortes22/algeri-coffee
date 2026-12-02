
<?php
session_start();    
$mensaje .="";
if(isset($_POST['btnAccion'])){

    switch($_POST['btnAccion']){
        case 'agregar':
                if(is_numeric(openssl_decrypt( $_POST['id'],COD,KEY))){
                $ID=openssl_decrypt( $_POST['id'],COD,KEY);
                $mensaje.="ok ID correcto" .$ID."</br>";
                }else{
                    $mensaje.="ups... ID incorrecto " .$ID;
                }
                
                if(is_string(openssl_decrypt( $_POST['nombre'],COD,KEY))){
                    $nombre=openssl_decrypt( $_POST['nombre'],COD,KEY);
                    $mensaje.="ok nombre correcto" .$nombre."</br>";
                    }else{
                        $mensaje.="ups... nombre incorrecto " .$nombre;
                    }



                if(is_numeric(openssl_decrypt( $_POST['precio'],COD,KEY))){
                    $precio=openssl_decrypt( $_POST['precio'],COD,KEY);
                    $mensaje.="ok precio correcto" .$precio ."</br>";
                    }else{
                        $mensaje.="ups... precio incorrecto " .$precio;
                    }

                    if(is_numeric(openssl_decrypt( $_POST['cantidad'],COD,KEY))){
                        $cantidad=openssl_decrypt( $_POST['cantidad'],COD,KEY);
                        $mensaje.="ok cantidad correcta" .$cantidad."</br>";
                        }else{
                            $mensaje.="ups... cantidad incorrecta " .$cantidad;
                        }
                   
                   
                        if(!isset($_SESSION['carrito'])){


                            $producto = array(

                                'id'=>$ID,
                                'nombre'=>$nombre,
                                'precio'=>$precio,
                                'cantidad'=>$cantidad
                                
                            );
                            $_SESSION['carrito'][0]=$producto;
                            //$mensaje="producto agregado al carrito";

                        } else{

                            //$idproducto = array_column($_SESSION['carrito'],"ID");
                            //if(in_array($ID,$idproducto)){
                               // echo "<script>alert(el producto ha sido seleccionado);</script>"
                            $numeroproducto=count($_SESSION['carrito']);
                              $producto = array(

                                'id'=>$ID,
                                'nombre'=>$nombre,
                                'precio'=>$precio,
                                'cantidad'=>$cantidad
                                
                            );
                            $_SESSION['carrito'][$numeroproducto]=$producto;
                            $mensaje="producto agregado al carrito"; 
                              // }
                        }


                        //$mensaje= print_r($_SESSION,true);
                     
            break;

            case 'Eliminar':

                if(is_numeric(openssl_decrypt( $_POST['id'],COD,KEY))){
                    $ID=openssl_decrypt( $_POST['id'],COD,KEY);
                     
                    foreach($_SESSION['carrito'] as $indice=>$producto){
                        if($producto['id']==$ID){
                            unset($_SESSION['carrito'][$indice]);
                            echo "<script>alert('elemento borrado..')</script>";
                        }

                    }


                    }else{
                        $mensaje.="ups... ID incorrecto " .$ID;
                    }



                break;

    }
   
}

?>