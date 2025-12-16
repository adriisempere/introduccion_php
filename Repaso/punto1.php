<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repaso - PHP</title>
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
        <h1>Repaso de PHP - Punto 1</h1>
        <p>En este primer punto repasaremos la <strong>sintaxis básica de PHP</strong>, cómo se declaran variables, los tipos de datos más comunes y las operaciones aritméticas fundamentales.  
        También veremos cómo mostrar resultados en pantalla y analizar la estructura de datos con funciones útiles.</p>

        <h3>Sintaxis y operaciones básicas</h3>
        <p>En esta sección aprenderás cómo se escriben los comentarios en PHP, cómo imprimir texto en pantalla y cómo declarar variables correctamente.  
        Se mostrarán ejemplos prácticos de operaciones con números y su salida real generada por PHP.</p>

        <p>Los comentarios de una línea se escriben con <mark>//</mark> o <mark>#</mark>.  
        Los comentarios de más de una línea se delimitan con <mark>/* contenido */</mark>.</p>

        <p>Para imprimir en pantalla se usa <mark>echo</mark> o <mark>print</mark>:</p>

        <pre><code>&lt;?php
echo "Hola Mundo";
print("Hola Mundo");
?&gt;</code></pre>

        <p>Las variables comienzan con <mark>$</mark> y distinguen entre mayúsculas y minúsculas:</p>

        <pre><code>&lt;?php
$miVariable = 10;
?&gt;</code></pre>

        <p>PHP trabaja con distintos tipos de datos:</p>
        <ul>
            <li><strong>int:</strong> Enteros (p. ej. <code>42</code>, <code>-7</code>)</li>
            <li><strong>float:</strong> Números decimales (p. ej. <code>3.14</code>)</li>
            <li><strong>string:</strong> Texto (p. ej. <code>"Hola"</code>)</li>
            <li><strong>bool:</strong> Valores lógicos (<code>true</code> o <code>false</code>)</li>
        </ul>

        <h3>Operaciones aritméticas</h3>
        <p>Las operaciones aritméticas permiten realizar cálculos con variables numéricas.  
        PHP soporta <mark>suma, resta, multiplicación, división y módulo</mark>.  
        Cada resultado puede almacenarse en una variable y mostrarse en pantalla.</p>

        <ul>
            <li><strong>+</strong> → Suma</li>
            <li><strong>-</strong> → Resta</li>
            <li><strong>*</strong> → Multiplicación</li>
            <li><strong>/</strong> → División</li>
            <li><strong>%</strong> → Módulo (resto de la división)</li>
        </ul>

        <h3>Ejemplo práctico</h3>
        <p>A continuación, se muestran varias operaciones básicas entre dos variables (<code>$a</code> y <code>$b</code>) y la impresión de sus resultados.</p>

        <pre><code>&lt;?php
$a = 10;
$b = 5;

$suma = $a + $b;
$resta = $a - $b;
$multiplicacion = $a * $b;
$division = $a / $b;
$modulo = $a % $b;

echo "Suma: $suma&lt;br&gt;";
echo "Resta: $resta&lt;br&gt;";
echo "Multiplicación: $multiplicacion&lt;br&gt;";
echo "División: $division&lt;br&gt;";
echo "Módulo: $modulo&lt;br&gt;";
?&gt;</code></pre>

        <div class="resultado">
            <?php
                $a = 10;
                $b = 5;
                $suma = $a + $b;
                $resta = $a - $b;
                $multiplicacion = $a * $b;
                $division = $a / $b;
                $modulo = $a % $b;

                echo "<h4>Resultados:</h4>";
                echo "Suma: " . $suma . "<br>";
                echo "Resta: " . $resta . "<br>";
                echo "Multiplicación: " . $multiplicacion . "<br>";
                echo "División: " . $division . "<br>";
                echo "Módulo: " . $modulo . "<br>";
            ?>
        </div>

        <!-- Tipos de datos simples -->
        <section>
            <h3>Tipos de datos simples</h3>
            <p>En este bloque se ejemplifican los tipos de <mark>datos primitivos</mark> de PHP y se analiza su estructura interna usando <code>var_dump()</code>, que muestra el <mark>tipo y el valor</mark> de cada variable.  
            También se incluye <code>print_r()</code> para mostrar el contenido de arrays de forma legible.</p>

            <pre><code>&lt;?php
$entero = 42;
$flotante = 3.14;
$cadena = "Hola";
$booleano = false;
$nulo = null;
$arreglo = ["a" => 1, "b" => 2];

var_dump($entero);
var_dump($flotante);
var_dump($cadena);
var_dump($booleano);
var_dump($nulo);
print_r($arreglo);
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    $entero = 42;
                    $flotante = 3.14;
                    $cadena = "Hola";
                    $booleano = false;
                    $nulo = null;
                    $arreglo = ["a" => 1, "b" => 2];

                    echo "<h4>Salida:</h4><pre>";
                    var_dump($entero);
                    var_dump($flotante);
                    var_dump($cadena);
                    var_dump($booleano);
                    var_dump($nulo);
                    print_r($arreglo);
                    echo "</pre>";
                ?>
            </div>
        </section>

        <!-- Constantes -->
        <section>
            <h3>Constantes predefinidas y mágicas</h3>
            <p>Las constantes son valores que <mark>no pueden cambiar durante la ejecución del programa</mark>.  
            PHP incluye muchas <mark>constantes predefinidas, como la versión del lenguaje o el sistema operativo</mark>.  
            También existen las <strong>constantes mágicas</strong>, que devuelven información del propio script, como el nombre del archivo o la línea actual.</p>

            <pre><code>&lt;?php
echo PHP_VERSION;
echo PHP_OS;
echo PHP_INT_MAX;

function ejemploFuncion() {
    echo __FUNCTION__;
}
class EjemploClase {
    public function metodo() {
        echo __METHOD__;
    }
}

echo __FILE__;
echo __DIR__;
echo __LINE__;
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    echo "<h4>Constantes del entorno:</h4>";
                    echo "PHP_VERSION: " . PHP_VERSION . "<br>";
                    echo "PHP_OS: " . PHP_OS . "<br>";
                    echo "PHP_INT_MAX: " . PHP_INT_MAX . "<br>";

                    echo "<h4>Constantes mágicas:</h4>";
                    echo "__FILE__: " . __FILE__ . "<br>";
                    echo "__DIR__: " . __DIR__ . "<br>";
                    echo "__LINE__: " . __LINE__ . "<br>";

                    function ejemploFuncion() {
                        echo '__FUNCTION__: ' . __FUNCTION__ . "<br>";
                    }
                    ejemploFuncion();

                    class EjemploClase {
                        public function metodo() {
                            echo '__METHOD__: ' . __METHOD__ . "<br>";
                        }
                    }
                    $obj = new EjemploClase();
                    $obj->metodo();
                ?>
            </div>
        </section>

        <!-- Variables dinámicas -->
        <section>
            <h3>Variables con nombres dinámicos</h3>
            <p>Variables con <em>nombres dinámicos</em> en PHP son variables cuyo nombre se construye o determina durante la 
                ejecución del programa, permitiendo crear y acceder a variables usando strings o valores de otras variables 
                como identificadores.</p>

            <pre><code>&lt;?php
$varName = 'saludo';
$$varName = 'Hola mundo';
echo $saludo;

for ($i = 1; $i <= 3; $i++) {
    ${'v'.$i} = 'valor'.$i;
}
echo "$v1 $v2 $v3";
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    $varName = 'saludo';
                    $$varName = 'Hola mundo';
                    echo "<strong>Variable dinámica:</strong> $saludo<br>";

                    for ($i = 1; $i <= 3; $i++) {
                        ${'v'.$i} = 'valor'.$i;
                    }
                    echo "<strong>Variables generadas:</strong> $v1 | $v2 | $v3<br>";
                ?>
            </div>
        </section>
    </main>
</body>
</html>
