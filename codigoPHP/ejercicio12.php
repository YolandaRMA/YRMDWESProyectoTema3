
<html>
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../webroot/css/estilos.css">
        <title>Variables superglobales</title>
    </head>
    <body>
        <header>
            <h2>Mostrar el contenido de las variables superglobales</h2>
        </header>
        <main>
            <?php
            // Recorremos el array $GLOBALS que contiene las variables globales
            
            /*$GLOBALS: array que contiene las variables del ámbito global.
            $nombre: recoge el nombre de cada variable (por ejemplo, _SERVER).   
            $contenido: recoge su contenido (el array correspondiente). */
            foreach ($GLOBALS as $nombre => $contenido) {             
                //metodo in_array() para seleccionar únicamente las ocho superglobales a mostrar.
                // Comprobamos si es una variable superglobal
                if (in_array($nombre, ['_SERVER', '_COOKIE', '_SESSION', '_REQUEST', '_GET', '_POST', '_FILES', '_ENV'])) {

                    echo "<h3>Contenido de \$$nombre</h3>";

                    // Mostramos el contenido o indicamos que la variable está vacía
                    if (empty($contenido)) {
                        echo "<p>Sin contenido disponible.</p>";
                    } else {
                        //se utiliza <pre> para conservar los espacios y saltos de línea del contenido
                        echo "<pre>";
                        print_r($contenido);
                        echo "</pre>";
                    }

                    echo "<hr>";//linea horizontal
                }
            }
            ?>
        </main>
        <footer>
            <p><a href="../indexProyectoTema3.php">Home</a></p>
            <div class="footer-text">
                <p>2026-27 IES Los Sauces. &copy; Todos los derechos reservados.<a href="../index.html">Yolanda Rodríguez Moreno</a></p>
                <time datetime="2026-09-30">Última actualización: 05 de Octubre de 2026</time>
            </div>
        </footer>
    </body>
</html>
