<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <title>Reservas</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">        
        <link href='https://fonts.googleapis.com/css?family=Oswald' rel='stylesheet' type='text/css'>
        <style type="text/css">
            body{
                font-family: Oswald, sans-serif;
            }
            h1{
                font-size: 18px;
            }
        </style>

    </head>
    <body>
        <div style="width:760px;">
            <img src="http://circulares.eurolatina.travel/logoweb.gif">
            <h3>Agencia: <?php echo $agencia;?></h3>

            <h4>Estimado(a): <?php echo $contacto;?></h4>
            <p>Gracias por su preferencia.</p>
            <p>Estamos procesando su solicitud de manera inmediata. A continuación sus datos:</p>
            
            <p>Identificador: <?php echo $formato."  Nro: ".$numeroReserva;?></p>
            <p><?php echo $codProducto;?> / <?php echo $producto;?></p>
            <p>Operadora: <?php echo $operador;?></p>
            <h3>Aprovechamos para darle a conocer algunas de nuestras <strong>OFERTAS DESTACADAS</strong></h3>

            <br>

            <img src="<?php echo $circular;?>" width="100%"/>



        </div>
        
    </body>
</html>