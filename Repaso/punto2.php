<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repaso - PHP Punto 2</title>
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
        <h1>Repaso de PHP - Punto 2</h1>
        <p>En este punto estudiaremos las <mark>estructuras de control</mark> de PHP, que nos permiten <strong>tomar decisiones</strong> 
        y <strong>repetir acciones</strong> en función de condiciones lógicas. Veremos ejemplos de <mark>condicionales</mark> 
        y de <mark>bucles</mark> como <mark>for</mark>, <mark>while</mark>, y <mark>do-while</mark>, junto con 
        instrucciones útiles como <mark>break</mark> y <mark>continue</mark>.</p>

        <section>
            <h3>Condicionales: if, else y elseif</h3>
            <p>Los condicionales sirven para ejecutar bloques de código si se cumple una determinada condición.  
            PHP evalúa la expresión entre paréntesis (<mark>if(condición)</mark>), y si el resultado es <mark>true</mark>, 
            ejecuta el bloque de instrucciones. También podemos usar <mark>else</mark> o <mark>elseif</mark> para manejar más casos.</p>

            <pre><code>&lt;?php
$numero = 8;

if ($numero &gt; 10) {
    echo "El número es mayor que 10";
} elseif ($numero == 10) {
    echo "El número es igual a 10";
} else {
    echo "El número es menor que 10";
}
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    $numero = 8;
                    if ($numero > 10) {
                        echo "El número es mayor que 10";
                    } elseif ($numero == 10) {
                        echo "El número es igual a 10";
                    } else {
                        echo "El número es menor que 10";
                    }
                ?>
            </div>
        </section>

        <section>
            <h3>Bucle <mark>for</mark></h3>
            <p>El bucle <mark>for</mark> se usa cuando sabemos cuántas veces queremos repetir una acción.  
            Consta de tres partes: inicialización, condición y actualización.  
            <mark>for (inicialización; condición; incremento)</mark></p>

            <pre><code>&lt;?php
for ($i = 1; $i &lt;= 5; $i++) {
    echo "Iteración número $i &lt;br&gt;";
}
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    for ($i = 1; $i <= 5; $i++) {
                        echo "Iteración número $i <br>";
                    }
                ?>
            </div>
        </section>

        <section>
            <h3>Bucle <mark>while</mark> y <mark>do-while</mark></h3>
            <p>El bucle <mark>while</mark> ejecuta su bloque mientras la condición sea verdadera.  
            En cambio, <mark>do-while</mark> ejecuta el bloque al menos una vez, incluso si la condición es falsa desde el principio.</p>

            <pre><code>&lt;?php
$contador = 1;
while ($contador &lt;= 3) {
    echo "Contador vale $contador&lt;br&gt;";
    $contador++;
}

$contador = 5;
do {
    echo "Ejecutado una vez aunque la condición sea falsa&lt;br&gt;";
    $contador++;
} while ($contador &lt; 5);
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    $contador = 1;
                    while ($contador <= 3) {
                        echo "Contador vale $contador<br>";
                        $contador++;
                    }

                    $contador = 5;
                    do {
                        echo "Ejecutado una vez aunque la condición sea falsa<br>";
                        $contador++;
                    } while ($contador < 5);
                ?>
            </div>
        </section>

        <section>
            <h3>Control de flujo: <mark>break</mark>, <mark>continue</mark> y <mark>exit</mark></h3>
            <p>Dentro de los bucles podemos alterar su comportamiento:  
            <ul>
                <li><mark>break</mark> → termina el bucle inmediatamente.</li>
                <li><mark>continue</mark> → salta a la siguiente iteración del bucle.</li>
                <li><mark>exit</mark> → detiene la ejecución del programa por completo.</li>
            </ul>
            Estos comandos deben usarse con cuidado, especialmente <mark>exit</mark>, ya que interrumpe el script por completo.</p>

            <pre><code>&lt;?php
for ($i = 1; $i &lt;= 5; $i++) {
    if ($i == 3) continue;
    if ($i == 5) break;
    echo "Valor actual: $i&lt;br&gt;";
}
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    for ($i = 1; $i <= 5; $i++) {
                        if ($i == 3) continue;
                        if ($i == 5) break;
                        echo "Valor actual: $i<br>";
                    }
                ?>
            </div>
        </section>
    </main>

    <footer>
        Repaso de PHP / Unidad 2 | <?php echo date("d/m/Y"); ?>
    </footer>
</body>
</html>
