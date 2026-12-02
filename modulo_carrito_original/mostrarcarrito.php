<?php
        include "global/config.php";
        
          include "carrito.php";
          include "template/cabecera.php";
          
        ?>
<br>
<h3>Lista de productos</h3>
<?php if(!empty( $_SESSION['carrito'])){ ?>
<table class="table table-dark table-bordered">
    <tbody>
        <tr>
            <th width="40%">Descripcion</th>
            <th width="15%" class="text-center">cantidad</th>
            <th width="20%" class="text-center">precio</th>
            <th width="20%" class="text-center">total</th>
            <th width="5%">----</th>
        </tr>
        <?php $total=0; ?>
        <?php foreach($_SESSION['carrito'] as $indice=>$producto){ ?>

        <tr>
            <td width="40%"><?php echo $producto['nombre'] ?></td>
            <td width="15%" class="text-center"><?php echo $producto['cantidad'] ?></td>
            <td width="20%" class="text-center"><?php echo $producto['precio']?></td>
            <td width="20%" class="text-center"><?php echo number_format($producto['precio']*$producto['cantidad'],2);  ?></td>
            <td width="5%">

            <!-- //rrrr -->

                <form action="" method="post">
                  <input type="hidden"name="id" id="id" value=" <?php echo openssl_encrypt($producto['id'],COD,KEY); ?>">
                <button
                name="btnAccion"
                class="btn btn-danger" 
                type="submit"
                value="Eliminar"
                >Eliminar</button>
                </form>

        
        </td>

       
        </tr>
        <?php $total+=($producto['precio']*$producto['cantidad']); ?>
       <?php }?>
        <tr>
            <td colspan="3" align="right"><h3>Total</h3>   </td>
            <td align="right"><h3> $ <?php echo number_format($total,2); ?></h3>  </td>
            <td></td>
        </tr>


       

    </tbody>

    <!-- <a href="https://wa.me/573182125475? text=<?php
        // foreach ($_SESSION['carrito'] as $producto) {
        //     echo $producto['nombre'] . ' ...' . $producto['cantidad'] . ' ...' . $producto['precio'] . '.    . ';
        // }
        
    
    ?>" target="_blank">
     <button>continua tu compra con un acesor de la empresa por medio de WhatsApp</button>
   </a> -->

</table>
 <a href="https://wa.me/573182125475? text=<?php
        foreach ($_SESSION['carrito'] as $producto) {
            echo $producto['nombre'] . ' ...' . $producto['cantidad'] . ' ...' . $producto['precio'] . '.    . ';
        }
        
    
        ?>" target="_blank">
        <div class="d-grid gap-2">
        <button type="button" class="btn btn-outline-success">continua tu compra con un asesor en WhatsApp</button>
        
</div>

      
      </a>

            


<?php }else{?>
    <div class="alert alert-success">
        no hay productos en el carrito.
    </div>
<?php } ?>



<?php 
    include "template/pie.php";
    ?>