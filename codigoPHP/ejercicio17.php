<!DOCTYPE html>
<html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ejercicio 17</title>
        <link rel="stylesheet" href="../webroot/css/estilos.css">

        <style>
            :root {
                --negro: #171717;
                --blanco: #ffffff;
                --fondo: #f5f2ee;
                --verde-suave: #e7f4ea;
                --verde-texto: #2f7a45;
                --rojo-suave: #f7d9d3;
                --rojo-texto: #a33c32;
                --gris-suave: #ece8e2;
                --borde: #d8d2ca;
                --salmon: #e8b4a5;
            }

            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            body {
                font-family: Arial, Helvetica, sans-serif;
                background-color: var(--fondo);
                color: var(--negro);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            header {
                background-color: var(--negro);
                color: var(--blanco);
                text-align: center;
                padding: 30px 20px;
            }

            header h1 {
                margin-bottom: 10px;
                font-size: 28px;
            }

            header p {
                color: #d8d8d8;
                font-size: 14px;
            }

            main {
                width: min(1200px, calc(100% - 40px));
                margin: 30px auto;
                display: flex;
                flex-direction: column;
                gap: 30px;
            }

            .intro,
            .bloque-teatro {
                background-color: var(--blanco);
                border: 1px solid var(--borde);
                border-radius: 14px;
                padding: 25px;
            }

            .intro h2,
            .bloque-teatro h2 {
                margin-bottom: 12px;
                font-size: 24px;
            }

            .intro p {
                line-height: 1.6;
                color: #555555;
            }

            .leyenda {
                display: flex;
                flex-wrap: wrap;
                gap: 18px;
                margin-top: 18px;
            }

            .leyenda-item {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 14px;
            }

            .muestra {
                width: 18px;
                height: 18px;
                border-radius: 4px;
                border: 1px solid var(--borde);
            }

            .muestra.libre {
                background-color: var(--verde-suave);
            }

            .muestra.ocupado {
                background-color: var(--rojo-suave);
            }

            .muestra.pasillo {
                background-color: var(--gris-suave);
            }

            .bloque-teatro h2 {
                margin-bottom: 8px;
            }

            .bloque-teatro .descripcion {
                margin-bottom: 20px;
                color: #666666;
                line-height: 1.5;
            }

            .escenario {
                margin: 0 auto 25px;
                width: min(700px, 100%);
                text-align: center;
                padding: 14px;
                border-radius: 10px;
                background: linear-gradient(to bottom, #2a2a2a, #111111);
                color: var(--blanco);
                font-weight: bold;
                letter-spacing: 2px;
                text-transform: uppercase;
            }

            .teatro {
                display: flex;
                flex-direction: column;
                gap: 8px;
                overflow-x: auto;
                padding-bottom: 8px;
            }

            .fila-teatro {
                display: flex;
                align-items: center;
                gap: 6px;
                min-width: max-content;
            }

            .etiqueta-fila {
                width: 70px;
                text-align: right;
                font-weight: bold;
                color: #555555;
                padding-right: 8px;
                font-size: 14px;
            }

            .asiento {
                min-width: 52px;
                height: 38px;
                padding: 4px 6px;
                border-radius: 8px;
                border: 1px solid var(--borde);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                text-align: center;
                font-size: 11px;
                font-weight: bold;
                line-height: 1.1;
            }

            .asiento.libre {
                background-color: var(--verde-suave);
                color: var(--verde-texto);
            }

            .asiento.ocupado {
                background-color: var(--rojo-suave);
                color: var(--rojo-texto);
            }

            .pasillo {
                width: 22px;
                height: 38px;
                background-color: transparent;
            }

            footer {
                margin-top: auto;
                background-color: var(--negro);
                color: var(--blanco);
                text-align: center;
                padding: 20px;
            }

            footer a {
                color: var(--blanco);
                text-decoration: none;
            }

            footer a:hover {
                color: var(--salmon);
            }

            .footer-text {
                margin-top: 10px;
                color: #d0d0d0;
                line-height: 1.6;
            }

            @media (max-width: 768px) {
                header h1 {
                    font-size: 24px;
                }

                .intro,
                .bloque-teatro {
                    padding: 20px;
                }

                .etiqueta-fila {
                    width: 60px;
                    font-size: 13px;
                }

                .asiento {
                    min-width: 46px;
                    height: 36px;
                    font-size: 10px;
                }
            }
        </style>
    </head>

    <body>
        <header>
            <h1>Array bidimensional de reservas de un teatro</h1>
            <p>Ejercicio 17 · Tema 3 · Desarrollo Web en Entorno Servidor</p>
        </header>

        <main>
            <?php
            /**
             * @author Yolanda Rodríguez Moreno
             * @since 09/12/2026
             * Ejercicio 17.
             *
             * Se crea una matriz bidimensional que representa las reservas
             * de un teatro de 20 filas y 15 asientos por fila. Después,
             * se muestran los asientos mediante tres recorridos distintos:
             * foreach, while y for. La salida se representa visualmente
             * con aspecto de teatro real.
             */
            // Se crea un teatro de 20 filas y 15 asientos por fila.
            // Todos los asientos se inicializan como libres (null).
            $aTeatro = [];

            for ($fila = 0; $fila < 20; $fila++) {
                for ($asiento = 0; $asiento < 15; $asiento++) {
                    $aTeatro[$fila][$asiento] = null;
                }
            }

            // Se ocupan algunos asientos con nombres de personas.
            $aTeatro[0][0] = "Ana";
            $aTeatro[0][1] = "Luis";
            $aTeatro[2][4] = "Marta";
            $aTeatro[5][7] = "Pedro";
            $aTeatro[19][14] = "Lucía";

            // Se muestra una función para pintar un asiento.
            function pintarAsiento($persona): string {
                if ($persona === null) {
                    return '<span class="asiento libre">Libre</span>';
                } else {
                    return '<span class="asiento ocupado">' . htmlspecialchars($persona, ENT_QUOTES, 'UTF-8') . '</span>';
                }
            }
            ?>

            <section class="intro">
                <h2>Distribución del teatro</h2>
                <p>
                    En este ejercicio se representa visualmente la ocupación
                    de un teatro. Los asientos libres aparecen en verde y
                    los asientos ocupados aparecen en rojo. Se mantiene el
                    mismo contenido de la matriz y se muestran los asientos
                    mediante tres tipos de recorrido distintos.
                </p>

                <div class="leyenda">
                    <div class="leyenda-item">
                        <span class="muestra libre"></span>
                        <span>Asiento libre</span>
                    </div>

                    <div class="leyenda-item">
                        <span class="muestra ocupado"></span>
                        <span>Asiento ocupado</span>
                    </div>

                    <div class="leyenda-item">
                        <span class="muestra pasillo"></span>
                        <span>Pasillo central</span>
                    </div>
                </div>
            </section>

            <section class="bloque-teatro">
                <h2>Recorrido con foreach()</h2>
                <p class="descripcion">
                    Se recorren las filas y los asientos sin utilizar
                    índices manualmente.
                </p>

                <div class="escenario">Escenario</div>

                <div class="teatro">
            <?php
            // Se recorre la matriz con foreach().
            foreach ($aTeatro as $numeroFila => $aFila) {
                echo '<div class="fila-teatro">';
                echo '<span class="etiqueta-fila">Fila ' . ($numeroFila + 1) . '</span>';

                foreach ($aFila as $numeroAsiento => $persona) {
                    // Se añade un pequeño pasillo visual tras el asiento 8.
                    if ($numeroAsiento === 8) {
                        echo '<span class="pasillo"></span>';
                    }

                    echo pintarAsiento($persona);
                }

                echo '</div>';
            }
            ?>
                </div>
            </section>
            <section class="bloque-teatro">
                <h2>Recorrido con while()</h2>
                <p class="descripcion">
                    Se recorren las filas y los asientos mediante contadores.
                </p>

                <div class="escenario">Escenario</div>

                <div class="teatro">
            <?php
            // Se recorre la matriz con while().
            $fila = 0;

            while ($fila < count($aTeatro)) {
                echo '<div class="fila-teatro">';
                echo '<span class="etiqueta-fila">Fila ' . ($fila + 1) . '</span>';

                $asiento = 0;

                while ($asiento < count($aTeatro[$fila])) {
                    // Se añade un pequeño pasillo visual tras el asiento 8.
                    if ($asiento === 8) {
                        echo '<span class="pasillo"></span>';
                    }

                    echo pintarAsiento($aTeatro[$fila][$asiento]);
                    $asiento++;
                }

                echo '</div>';
                $fila++;
            }
            ?>
                </div>
            </section>

            <section class="bloque-teatro">
                <h2>Recorrido con for()</h2>
                <p class="descripcion">
                    Se recorren las filas y los asientos utilizando índices
                    en ambos bucles.
                </p>

                <div class="escenario">Escenario</div>

                <div class="teatro">
<?php
// Se recorre la matriz con for().
for ($fila = 0; $fila < count($aTeatro); $fila++) {
    echo '<div class="fila-teatro">';
    echo '<span class="etiqueta-fila">Fila ' . ($fila + 1) . '</span>';

    for ($asiento = 0; $asiento < count($aTeatro[$fila]); $asiento++) {
        // Se añade un pequeño pasillo visual tras el asiento 8.
        if ($asiento === 8) {
            echo '<span class="pasillo"></span>';
        }

        echo pintarAsiento($aTeatro[$fila][$asiento]);
    }

    echo '</div>';
}
?>
                </div>
            </section>
        </main>

        <footer>
            <p><a href="../indexProyectoTema3.php">Home</a></p>
            <div class="footer-text">
                <p>
                    2026-27 IES Los Sauces. &copy; Todos los derechos reservados.
                    <a href="../index.html">Yolanda Rodríguez Moreno</a>
                </p>
                <time datetime="2026-12-09">Última actualización: 9 de Diciembre de 2026</time>
            </div>
        </footer>
    </body>
</html>