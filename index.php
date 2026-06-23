<?php
    //Cargar imagenes en un vector
    $imagenes = ["galaxia.jpg", "paisajes.webp", "perro.jpg", "ternero.jpg"];

    //Sacamos una imagen aleatoria utilizando una función 
    $indiceAleatorio = array_rand($imagenes);
 
    $imagenSeleccionada = $imagenes[$indiceAleatorio];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeria</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container text-center">
        <h1>Generador de imagenes al azar</h1>
        <h2 class="fs-6">Developer: @Andrea Monje </h2>
        <!-- Mostrar una imagen elegida por PHP -->
        <img class="rounded" src="image/<?php echo $imagenSeleccionada ;?>" alt="" title="<?php echo $imagenSeleccionada ?>">

        <!-- boton para recargar imagen -->
        <div class="mt-3">
            <form action="" method="post">
                <button class="btn btn-outline-danger" type="submit">Mostrar otra imagen!!</button>
            </form>
        </div>
    </div>
</body>
</html>