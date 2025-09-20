<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
        foreach($datos as $plan):
    ?>
    <div class="card" style="width: 18rem;">
        <img src="https://cdn-icons-png.flaticon.com/512/4423/4423898.png" class="card-img-top" width="100px" alt="...">
        <div class="card-body">
            <h5 class="card-title"><?=$plan['nombre']?></h5>
            <p class="card-text"><?=$plan['pago_mensual']?></p>
            <a href="#" class="btn btn-primary">Go somewhere</a>
        </div>
    </div>
    <?php
        endforeach;
    ?>
</body>

</html>