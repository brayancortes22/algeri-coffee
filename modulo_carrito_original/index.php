<?php
        include "global/config.php";
          include "global/conexion.php";
          include "carrito.php";
          include "template/cabecera.php";
          
        ?>
        <?php if($mensaje!=""){?>
        <div class="alert alert-success" role="alert">
               
        <?php
          print_r($mensaje);

        $mensaje="producto agregado al carrito";
        
        
        ?>

            <a href="mostrarcarrito.php" class="badge badge-success"> ver carrito</a>
        </div>
        <?php } ?>
        <div class="row">

       

        <?php
        
         $sentencia= $pdo->prepare ("SELECT * FROM productos ");
          $sentencia->execute ();
           $listaProductos=$sentencia->fetchAll (PDO::FETCH_ASSOC);
          
            
        ?>
        <?php

            //  echo $msj ; 

            foreach($listaProductos as $productos){?>
                <div class="col-3">
                    <div class="card">

                            <img alt="titulo" class="card-img-top" src="<?php echo $productos['Imagen']?>" heigth="317px">

                        <div class="card-body">
                            <span><?php echo $productos['nomProducto']?></span>
                            <h5 class="card-title">$<?php echo $productos['valProducto']?></h5>
                            <p class="card-text"><?php echo $productos['Description']?></p>
                        
                
                            <form action="" method="post">

                                <input type="hidden"name="id" id="id" value=" <?php echo openssl_encrypt($productos['id'],COD,KEY); ?>">

                                <input type="hidden"name="nombre" id="nombre" value="<?php echo openssl_encrypt($productos['nomProducto'],COD,KEY);?>">

                                <input type="hidden"name="precio" id="precio" value="<?php echo openssl_encrypt($productos['valProducto'],COD,KEY);?>">

                                <input type="hidden"name="cantidad" id="cantidad" value="<?php echo openssl_encrypt(1,COD,KEY); ?>">

                                    <button class="btn btn-primary" type="submit" name="btnAccion" 
                                    value="agregar">agregar al carrito</button>

                            </form>
                                
                    

                        </div>
                    </div>
                </div>
                
         <?php  }
        ?>
       
            
            
    <?php 
    include "template/pie.php";
    ?>

