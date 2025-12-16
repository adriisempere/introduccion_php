<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repaso - PHP Punto 5</title>
    <link rel="stylesheet" href="./css/estilos_repaso.css">
</head>
<body>
    <header>
        <div class="navegacion">
            <ul>
                <li><a href="./punto1.php">Punto 1</a></li>
                <li><a href="./punto2.php">Punto 2</a></li>
                <li><a href="./punto3.php">Punto 3</a></li>
                <li><a href="./punto4.php">Punto 4</a></li>
                <li><a href="./punto5.php">Punto 5</a></li>
                <li><a href="./pruebas.php">Pruebas</a></li>
            </ul>
        </div>
    </header>

    <main class="contenido">
        <h1>Repaso de PHP - Punto 5</h1>
        <p>En este último punto estudiaremos las sentencias <mark>include</mark>, <mark>require</mark>, <mark>include_once</mark> y <mark>require_once</mark>.  
        Estas permiten <strong>reutilizar código</strong> (como cabeceras, pies o funciones) en diferentes archivos PHP sin tener que copiar y pegar el mismo contenido.  
        Son esenciales para mantener una buena <mark>modularidad</mark> y un código más limpio y mantenible.</p>

        <section>
            <h3>Incluir archivos con <mark>include</mark></h3>
            <p>La instrucción <mark>include</mark> inserta el contenido de un archivo externo en el punto donde se llama.  
            Si el archivo no se encuentra, PHP muestra una advertencia (<mark>warning</mark>) pero continúa ejecutando el script.</p>

            <pre><code>&lt;?php
// cabecera.php
echo "&lt;h1 style='color:blue;'&gt;DWES: Desarrollo Web en Entorno Servidor&lt;/h1&gt;";
echo "&lt;h2 style='color:red;'&gt;Material para el alumnado&lt;/h2&gt;";
?&gt;</code></pre>

            <p>Luego, podemos incluirlo desde otro archivo:</p>

            <pre><code>&lt;?php
include "cabecera.php";
echo "Hola, mundo!";
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    echo "<h4>Ejemplo simulado de include:</h4>";
                    echo "<div style='border-left:4px solid #0078d7;padding-left:10px;'>";
                    echo "<h1 style='color:blue;'>DWES: Desarrollo Web en Entorno Servidor</h1>";
                    echo "<h2 style='color:red;'>Material para el alumnado</h2>";
                    echo "Hola, mundo!";
                    echo "</div>";
                ?>
            </div>
        </section>

        <section>
            <h3>Usar <mark>require</mark></h3>
            <p>La instrucción <mark>require</mark> funciona igual que <mark>include</mark>,  
            pero si el archivo no existe o no puede cargarse, <strong>produce un error fatal</strong> y detiene la ejecución del programa.  
            Se usa cuando el archivo incluido es imprescindible para el correcto funcionamiento del script.</p>

            <pre><code>&lt;?php
require "config.php";
echo "Archivo requerido correctamente.";
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    echo "Si el archivo <mark>config.php</mark> no existiera, el script se detendría inmediatamente.";
                ?>
            </div>
        </section>

        <section>
            <h3><mark>include_once</mark> y <mark>require_once</mark></h3>
            <p>Las versiones con <mark>_once</mark> verifican si el archivo ya ha sido incluido anteriormente.  
            Si es así, no se vuelve a cargar, evitando duplicaciones y mejorando el rendimiento.  
            Son especialmente útiles cuando se incluyen archivos de funciones o clases que podrían repetirse.</p>

            <pre><code>&lt;?php
include_once "funciones.php";
require_once "conexion.php";
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    echo "Estos comandos aseguran que los archivos solo se incluyan una vez por ejecución.";
                ?>
            </div>
        </section>

        <section>
            <h3>Ventajas de usar archivos incluidos</h3>
            <p>Utilizar <mark>include</mark> o <mark>require</mark> ofrece múltiples beneficios:</p>
            <ul>
                <li>Evita duplicar código en varios archivos.</li>
                <li>Facilita el mantenimiento (si cambias algo en el archivo incluido, se actualiza en todos los lugares donde se usa).</li>
                <li>Permite organizar el proyecto en módulos reutilizables.</li>
                <li>Reduce errores y mejora la legibilidad del código.</li>
            </ul>
        </section>
    </main>

    <footer>
        Repaso de PHP / Unidad 2 | <?php echo date("d/m/Y"); ?>
    </footer>
</body>
</html>
