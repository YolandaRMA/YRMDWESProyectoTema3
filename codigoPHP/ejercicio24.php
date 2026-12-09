<!DOCTYPE html>
<html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ejercicio 24</title>
        <link rel="stylesheet" href="../webroot/css/estilos.css">

        <style>
            :root {
                --negro: #171717;
                --blanco: #ffffff;
                --fondo: #f5f2ee;
                --obligatorio: #fff8d9;
                --opcional: #ffffff;
                --bloqueado: #e5e5e5;
                --error: #b3261e;
                --verde: #e6efe7;
                --salmon: #efd0c3;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                padding: 0;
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
                padding: 25px 20px;
                margin: 0;
            }

            header h1 {
                margin: 0 0 10px;
                font-size: 26px;
                color: var(--blanco);
            }

            header p {
                margin: 0;
                font-size: 14px;
                color: #dddddd;
            }

            main {
                width: calc(100% - 40px);
                max-width: 720px;
                margin: 30px auto;
                padding: 30px;
                background-color: var(--blanco);
                border: 1px solid #e4e0db;
                border-radius: 12px;
            }

            main h2 {
                margin: 0 0 10px;
                font-size: 23px;
            }

            .introduccion {
                margin-bottom: 20px;
                color: #666666;
                font-size: 14px;
            }

            .leyenda {
                display: flex;
                flex-wrap: wrap;
                gap: 18px;
                padding: 15px 0;
                margin-bottom: 20px;
                border-bottom: 1px solid #dddddd;
                font-size: 12px;
            }

            .leyenda span {
                display: flex;
                align-items: center;
                gap: 6px;
            }

            .muestra {
                width: 13px;
                height: 13px;
                border: 1px solid #bbbbbb;
                border-radius: 3px;
            }

            form {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
            }

            .campo {
                display: flex;
                flex-direction: column;
                gap: 7px;
                margin: 0;
            }

            .campo-completo {
                grid-column: 1 / -1;
            }

            label {
                font-size: 14px;
                font-weight: bold;
            }

            input,
            select {
                width: 100%;
                min-height: 42px;
                padding: 11px 12px;
                border: 1px solid #cccccc;
                border-radius: 6px;
                font-family: inherit;
                font-size: 14px;
                color: var(--negro);
            }

            input:focus,
            select:focus {
                outline: 2px solid var(--salmon);
                border-color: #b89788;
            }

            .obligatorio {
                background-color: var(--obligatorio);
            }

            .opcional {
                background-color: var(--opcional);
            }

            .bloqueado {
                background-color: var(--bloqueado);
                color: #555555;
                cursor: default;
            }

            .error {
                margin: 0;
                color: var(--error);
                font-size: 13px;
            }

            button {
                grid-column: 1 / -1;
                width: 100%;
                padding: 13px;
                margin-top: 5px;
                border: none;
                border-radius: 6px;
                background-color: var(--negro);
                color: var(--blanco);
                font-size: 15px;
                font-weight: bold;
                cursor: pointer;
                transition: background-color 0.2s, color 0.2s;
            }

            button:hover {
                background-color: var(--salmon);
                color: var(--negro);
            }

            .resultado {
                padding: 24px;
                background-color: var(--verde);
                border: 1px solid #cdded0;
                border-radius: 8px;
            }

            .resultado h2 {
                margin-bottom: 20px;
            }

            .resultado p {
                display: flex;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 10px;
                margin: 0;
                padding: 12px 0;
                border-bottom: 1px solid #cdded0;
                font-size: 15px;
                overflow-wrap: anywhere;
            }

            .resultado p:last-of-type {
                border-bottom: none;
            }

            .volver {
                display: block;
                margin-top: 20px;
                padding: 12px;
                background-color: var(--negro);
                color: var(--blanco);
                text-align: center;
                text-decoration: none;
                border-radius: 6px;
                transition: background-color 0.2s, color 0.2s;
            }

            .volver:hover {
                background-color: var(--salmon);
                color: var(--negro);
            }

            footer {
                margin-top: auto;
                padding: 20px;
                background-color: var(--negro);
                color: var(--blanco);
                text-align: center;
                font-size: 13px;
            }

            footer a {
                color: var(--blanco);
                text-decoration: none;
            }

            footer a:hover {
                color: var(--salmon);
            }

            .footer-text {
                color: #cccccc;
                line-height: 1.6;
            }

            @media (max-width: 600px) {
                main {
                    margin: 20px auto;
                    padding: 20px;
                }

                form {
                    grid-template-columns: 1fr;
                }

                header h1 {
                    font-size: 22px;
                }
            }
        </style>
    </head>

    <body>

        <header>
            <h1>Formulario de datos personales</h1>
            <p>DWES · Tema 3 · Ejercicio 24</p>
        </header>

        <main>
            <?php
            /**
             * @author Yolanda Rodríguez Moreno
             * Ejercicio 24.
             *
             * Se recogen y validan los datos personales introducidos
             * mediante un formulario. El sueldo se recibe con coma
             * decimal, se convierte a float para su tratamiento interno
             * y se muestra nuevamente con coma decimal.
             */

            // Se carga la librería que contiene las funciones de validación.
            require_once '../core/231018libreriaValidacion.php';

            // Se inicializa el array que almacena los errores.
            $aErrores = [
                'nombre' => null,
                'fechaDeNacimiento' => null,
                'sueldo' => null,
                'sexo' => null,
                'profesion' => null
            ];

            // Se inicializa el array que almacena las respuestas válidas.
            $aRespuestas = [
                'nombre' => '',
                'fechaDeNacimiento' => '',
                'sueldo' => 0.0,
                'sexo' => '',
                'profesion' => ''
            ];

            // Se indica inicialmente que el formulario no se ha validado.
            $entradaOK = false;

            // Se comprueba si se ha pulsado el botón de envío.
            if (isset($_REQUEST['enviar'])) {

                // Se comprueba que el nombre sea obligatorio y alfabético.
                $aErrores['nombre'] = validacionFormularios::comprobarAlfabetico(
                        $_REQUEST['nombre'] ?? '',
                        100,
                        1,
                        1
                );

                // Se comprueba que la fecha sea obligatoria y no sea futura.
                $aErrores['fechaDeNacimiento'] = validacionFormularios::validarFecha(
                        $_REQUEST['fechaDeNacimiento'] ?? '',
                        date('Y-m-d'),
                        '1900-01-01',
                        1
                );

                // Se valida el sueldo recibido en formato monetario español.
                // Se comprueba que sea obligatorio y no sea negativo.
                $aErrores['sueldo'] = validacionFormularios::comprobarFloatMonetarioES(
                        $_REQUEST['sueldo'] ?? '',
                        PHP_FLOAT_MAX,
                        0,
                        1
                );

                // Se comprueba que el sexo corresponda a una opción permitida.
                $aErrores['sexo'] = in_array(
                                $_REQUEST['sexo'] ?? '',
                                ['F', 'M', 'N'],
                                true
                        ) ? null : 'Debe seleccionar una opción.';

                // Se valida la profesión, que es un campo opcional.
                $aErrores['profesion'] = validacionFormularios::comprobarAlfabetico(
                        $_REQUEST['profesion'] ?? '',
                        100,
                        1,
                        0
                );

                // Se considera válida la entrada hasta encontrar un error.
                $entradaOK = true;

                // Se recorren los errores para comprobar si alguno
                // contiene un mensaje de validación.
                foreach ($aErrores as $error) {
                    if ($error !== null) {
                        $entradaOK = false;
                        break;
                    }
                }

                // Si no hay errores, se guardan las respuestas del formulario.
                if ($entradaOK) {
                    $aRespuestas['nombre'] = $_REQUEST['nombre'];
                    $aRespuestas['fechaDeNacimiento'] = $_REQUEST['fechaDeNacimiento'];

                    // Se sustituye la coma decimal por un punto mediante
                    // str_replace() y se convierte el resultado a float.
                    // De esta forma se pueden realizar operaciones numéricas.
                    $aRespuestas['sueldo'] = (float) str_replace( ',', '.',  $_REQUEST['sueldo'] );

                    $aRespuestas['sexo'] = $_REQUEST['sexo'];
                    $aRespuestas['profesion'] = $_REQUEST['profesion'] ?? '';
                }
            }
            // Si los datos no son válidos, se muestra el formulario.
            if (!$entradaOK) {
                ?>
                <h2>Datos personales</h2>
                <p class="introduccion">
                    Introduzca los datos solicitados.
                </p>
                <div class="leyenda">
                    <span>
                        <span class="muestra obligatorio"></span>
                        Obligatorio
                    </span>
                    <span>
                        <span class="muestra opcional"></span>
                        Opcional
                    </span>
                    <span>
                        <span class="muestra bloqueado"></span>
                        Bloqueado
                    </span>
                </div>
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>" method="post">
                    <div class="campo campo-completo">
                        <label for="nombre">Nombre:</label>
                        <!-- Se conserva el nombre si no contiene errores. -->
                        <input type="text" id="nombre"  name="nombre"  class="obligatorio"
                            value="<?php echo htmlspecialchars(empty($aErrores['nombre']) ? ($_REQUEST['nombre'] ?? '') : '', ENT_QUOTES, 'UTF-8'); ?>"required >
                        <?php
                        // Se muestra el mensaje de error del nombre.
                        if ($aErrores['nombre'] !== null) {
                            echo '<p class="error">' . htmlspecialchars($aErrores['nombre'], ENT_QUOTES, 'UTF-8') . '</p>';
                        }
                        ?>
                    </div>
                    <div class="campo">
                        <label for="fechaDeNacimiento">Fecha de nacimiento:</label>
                        <!-- Se conserva la fecha introducida cuando es válida. -->
                        <input
                            type="date"
                            id="fechaDeNacimiento"
                            name="fechaDeNacimiento"
                            class="obligatorio"
                            value="<?php echo htmlspecialchars(empty($aErrores['fechaDeNacimiento']) ? ($_REQUEST['fechaDeNacimiento'] ?? '') : '', ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                        <?php
                        // Se muestra el mensaje de error de la fecha.
                        if ($aErrores['fechaDeNacimiento'] !== null) {
                            echo '<p class="error">' . htmlspecialchars($aErrores['fechaDeNacimiento'], ENT_QUOTES, 'UTF-8') . '</p>';
                        }
                        ?>
                    </div>
                    <div class="campo">
                        <label for="sueldo">Sueldo (€):</label>
                        <!-- Se permite introducir el sueldo con coma decimal. -->
                        <input type="text" id="sueldo" name="sueldo" class="obligatorio" inputmode="decimal"  placeholder="Ejemplo: 1250,50"
                            value="<?php echo htmlspecialchars(empty($aErrores['sueldo']) ? ($_REQUEST['sueldo'] ?? '') : '', ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                        <?php
                        // Se muestra el mensaje de error del sueldo.
                        if ($aErrores['sueldo'] !== null) {
                            echo '<p class="error">' . htmlspecialchars($aErrores['sueldo'], ENT_QUOTES, 'UTF-8') . '</p>';
                        }
                        ?>
                    </div>
                    <div class="campo">
                        <label for="sexo">Sexo:</label>
                        <!-- Se muestran las tres opciones disponibles. -->
                        <select id="sexo" name="sexo" class="obligatorio" required>
                            <option value="">Seleccione una opción</option>
                            <option value="F" <?php echo (($_REQUEST['sexo'] ?? '') === 'F') ? 'selected' : ''; ?>>
                                Femenino
                            </option>
                            <option value="M" <?php echo (($_REQUEST['sexo'] ?? '') === 'M') ? 'selected' : ''; ?>>
                                Masculino
                            </option>
                            <option value="N" <?php echo (($_REQUEST['sexo'] ?? '') === 'N') ? 'selected' : ''; ?>>
                                Prefiero no decirlo
                            </option>
                        </select>
                        <?php
                        // Se muestra el mensaje de error del sexo.
                        if ($aErrores['sexo'] !== null) {
                            echo '<p class="error">' . htmlspecialchars($aErrores['sexo'], ENT_QUOTES, 'UTF-8') . '</p>';
                        }
                        ?>
                    </div>

                    <div class="campo">
                        <label for="profesion">Profesión (opcional):</label>

                        <!-- Se permite dejar la profesión vacía. -->
                        <input type="text" id="profesion" name="profesion" class="opcional" value="<?php echo htmlspecialchars(empty($aErrores['profesion']) ? ($_REQUEST['profesion'] ?? '') : '', ENT_QUOTES, 'UTF-8'); ?>">
                        <?php
                        // Se muestra el mensaje de error de la profesión.
                        if ($aErrores['profesion'] !== null) {
                        echo '<p class="error">' . htmlspecialchars($aErrores['profesion'], ENT_QUOTES, 'UTF-8') . '</p>';
                        }
                        ?>
                    </div>
                    <div class="campo campo-completo">
                        <label for="pais">País:</label>
                        <!-- Se muestra España en un campo que no permite modificarlo. -->
                        <input type="text" id="pais"  name="pais" class="bloqueado" value="España" readonly >
                    </div>
                    <!-- Se envían los datos para validarlos en PHP. -->
                    <button type="submit" name="enviar">
                        Enviar formulario
                    </button>
                </form>
                <?php
                // Si los datos son válidos, se muestran los resultados.
            } else {
                ?>
                <section class="resultado">

                    <h2>Datos introducidos</h2>

                    <?php
                    // Se muestra el nombre introducido.
                    echo '<p><strong>Nombre:</strong> ' . htmlspecialchars($aRespuestas['nombre'], ENT_QUOTES, 'UTF-8') . '</p>';

                    // Se convierte la fecha al formato día/mes/año.
                    $fecha = new DateTime($aRespuestas['fechaDeNacimiento']);

                    echo '<p><strong>Fecha de nacimiento:</strong> ' . $fecha->format('d/m/Y') . '</p>';
                    // Se muestra el sueldo utilizando el formato español.
                    // number_format() recibe el número, la cantidad de
                    // decimales, el separador decimal y el de miles.
                    echo '<p><strong>Sueldo:</strong> ' . number_format($aRespuestas['sueldo'], 2, ',', '') . ' €</p>';

                    // Se rlaciona cada código del desplegable con su texto.
                    $sexo = [
                        'F' => 'Femenino',
                        'M' => 'Masculino',
                        'N' => 'Prefiero no decirlo'
                    ];
                    echo '<p><strong>Sexo:</strong> ' . $sexo[$aRespuestas['sexo']] . '</p>';
                    // Se muestra la profesión o se indica que no se ha introducido.
                    $profesion = $aRespuestas['profesion'] !== '' ? $aRespuestas['profesion'] : 'No indicada';
                    echo '<p><strong>Profesión:</strong> ' . htmlspecialchars($profesion, ENT_QUOTES, 'UTF-8') . '</p>';
                    // Se muestra el país establecido en el formulario.
                    echo '<p><strong>País:</strong> España</p>';
                    ?>
                    <a class="volver" href="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>">
                        Volver al formulario
                    </a>

                </section>

                <?php
            }
            ?>

        </main>
        <footer>
            <p><a href="../indexProyectoTema3.php">Home</a> </p>
            <div class="footer-text">
                <p>
                    <a href="../index.html">Yolanda Rodríguez Moreno</a>
                    · IES Los Sauces
                </p>
                <time datetime="2026-12-09">
                    Última actualización: 9 de Diciembre de 2026
                </time>
                <p>
                    &copy; 2026-27 Todos los derechos reservados.
                </p>
            </div>
        </footer>
    </body>
</html>