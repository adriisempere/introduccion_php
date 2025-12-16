<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repaso - PHP Punto 3</title>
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
        <h1>Repaso de PHP - Punto 3</h1>
        <p>En este apartado aprenderás a trabajar con <mark>fechas y tiempos</mark> en PHP usando objetos de la clase <mark>DateTime</mark>.  
        Verás cómo crear fechas, calcular diferencias entre ellas con <mark>date_diff()</mark> y mostrar resultados personalizados con <mark>format()</mark>.  
        Este manejo es fundamental para aplicaciones que dependan de intervalos, vencimientos o calendarios.</p>

        <section>
            <h3>Creación de objetos <mark>DateTime</mark></h3>
            <p>Para crear una fecha se utiliza la función <mark>date_create()</mark> o directamente el constructor <mark>new DateTime()</mark>.  
            Si no se pasa ningún parámetro, PHP usará la fecha y hora actuales del sistema.</p>

            <pre><code>&lt;?php
$fechaActual = new DateTime();
$fechaFija = new DateTime("2025-12-31");

echo "Fecha actual: " . $fechaActual-&gt;format("d/m/Y H:i:s") . "&lt;br&gt;";
echo "Fecha fija: " . $fechaFija-&gt;format("d/m/Y");
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    $fechaActual = new DateTime();
                    $fechaFija = new DateTime("2025-12-31");
                    echo "Fecha actual: " . $fechaActual->format("d/m/Y H:i:s") . "<br>";
                    echo "Fecha fija: " . $fechaFija->format("d/m/Y");
                ?>
            </div>
        </section>

        <section>
            <h3>Calcular diferencias entre fechas con <mark>date_diff()</mark></h3>
            <p>La función <mark>date_diff()</mark> devuelve un objeto que representa la diferencia entre dos fechas.  
            Con el método <mark>format()</mark> podemos mostrar el resultado en días, meses o años según el formato usado:  
            <mark>%a</mark> (días totales), <mark>%m</mark> (meses), <mark>%y</mark> (años), etc.</p>

            <pre><code>&lt;?php
$hoy = date_create(date("Y-m-d"));
$finDeAnio = date_create("2025-12-31");
$diferencia = date_diff($hoy, $finDeAnio);
$diasRestantes = $diferencia-&gt;format("%a");

echo "Faltan $diasRestantes días para fin de año.";
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    $hoy = date_create(date("Y-m-d"));
                    $finDeAnio = date_create("2025-12-31");
                    $diferencia = date_diff($hoy, $finDeAnio);
                    $diasRestantes = $diferencia->format("%a");
                    echo "Faltan $diasRestantes días para fin de año.";
                ?>
            </div>
        </section>

        <section>
            <h3>Formatear fechas con <mark>format()</mark></h3>
            <p>El método <mark>format()</mark> nos permite mostrar la fecha en distintos formatos.  
            Algunos símbolos más usados son:</p>
            <ul>
                <li><mark>d</mark> → día (2 dígitos)</li>
                <li><mark>m</mark> → mes (2 dígitos)</li>
                <li><mark>Y</mark> → año completo (4 dígitos)</li>
                <li><mark>H</mark> → hora (00–23)</li>
                <li><mark>i</mark> → minutos</li>
                <li><mark>s</mark> → segundos</li>
            </ul>

            <pre><code>&lt;?php
$fecha = new DateTime("2025-10-28 14:30:00");

echo $fecha-&gt;format("d/m/Y H:i:s") . "&lt;br&gt;";
echo $fecha-&gt;format("l, d F Y") . "&lt;br&gt;";
echo $fecha-&gt;format("Y-m-d");
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    $fecha = new DateTime("2025-10-28 14:30:00");
                    echo $fecha->format("d/m/Y H:i:s") . "<br>";
                    echo $fecha->format("l, d F Y") . "<br>";
                    echo $fecha->format("Y-m-d");
                ?>
            </div>
        </section>

        <section>
            <h3>Modificar fechas con <mark>modify()</mark> y <mark>add()</mark></h3>
            <p>La clase <mark>DateTime</mark> también permite modificar fechas fácilmente.  
            Podemos sumar o restar intervalos de tiempo con <mark>modify()</mark> o con <mark>add()</mark> y un objeto <mark>DateInterval</mark>.</p>

            <pre><code>&lt;?php
$fecha = new DateTime("2025-10-28");
$fecha-&gt;modify("+10 days");
echo "Diez días después: " . $fecha-&gt;format("d/m/Y") . "&lt;br&gt;";

$intervalo = new DateInterval("P1M");
$fecha-&gt;add($intervalo);
echo "Un mes después: " . $fecha-&gt;format("d/m/Y");
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    $fecha = new DateTime("2025-10-28");
                    $fecha->modify("+10 days");
                    echo "Diez días después: " . $fecha->format("d/m/Y") . "<br>";

                    $intervalo = new DateInterval("P1M");
                    $fecha->add($intervalo);
                    echo "Un mes después: " . $fecha->format("d/m/Y");
                ?>
            </div>
        </section>
    </main>

    <footer>
        Repaso de PHP / Unidad 2 | <?php echo date("d/m/Y"); ?>
    </footer>
</body>
</html>
