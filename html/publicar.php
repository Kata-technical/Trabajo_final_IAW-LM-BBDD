<?php
require_once("../php/comun.php");  
$conexion = conectar($serv, $usu, $pwd, $bd);
$categorias = $conexion->query("SELECT cod_categoria, nombre FROM categorias");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Producto</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header class="header-container">
        <div class="logo-container">
            <img src="../imagenes/logo.png" width="50px" height="50px" alt="Logo Katafy">
            <h1 class="logo">Katafy</h1>
        </div>
        <div class="header-center">
            Aqui puedes vender tus productos
        </div>
        <div class="botones-container">
            <a href="home.php" class="boton">Inicio</a>
            <a href="perfil.php" class="boton">Perfil</a>
            <a href="../php/logout.php" class="boton">Cerrar sesión</a>
        </div>
    </header>

    <form action="../php/vender.php" class="login-contenedor" method="POST" enctype='multipart/form-data'>
            
            <h2>Vender Producto</h2>
        <label>Nombre del producto:</label>
        <input type="text" id="nombre" name="nombre" required>
        
        <label>Descripción:</label>
        <input id="text" name="descripcion" required>
        
        <label>Precio:</label>
        <input type="number" id="precio" name="precio" step="0.01" required>
        
        <label>Categoría:</label>
        <select id="categoria" name="categoria" required>
            <?php while ($cat = $categorias->fetch_assoc()): ?>
                <option value="<?php echo $cat['cod_categoria']; ?>">
                    <?php echo $cat['nombre']; ?>
                </option>
            <?php endwhile; ?> <!-- Cerrar el bucle while (hay que ponerlo porque aqui los parentesis estan raros ponerlos)-->
        </select>
        
        <label>Nombre de la imagen de el producto:</label>
        <input type="hidden" name="MAX_FILE_SIZE" value="100000"/> 
        <input type="file" id="imagen" name="imagen" accept="imagenes/*" required>
        
        <button type="submit">Registrar Producto</button>
    </form>


    
    <footer class="footer">
        <p>&copy; 2025 Katafy. Todos los derechos reservados.</p>
        <p>Desarrollado por d.catalá</p>
    </footer>
</body>
</html>