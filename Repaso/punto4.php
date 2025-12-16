<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repaso - PHP Punto 4</title>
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
        <h1>Repaso de PHP - Punto 4</h1>
        <p>En este punto aprenderás a trabajar con <mark>arrays</mark> o <mark>colecciones</mark> de datos en PHP.  
        Verás cómo crear <mark>arrays indexados</mark>, <mark>asociativos</mark> y <mark>multidimensionales</mark>,  
        además de cómo recorrerlos utilizando la estructura <mark>foreach</mark>.  
        Los arrays son estructuras clave para almacenar y manipular conjuntos de información como listas, registros o datos de usuarios.</p>

        <section>
            <h3>Arrays indexados</h3>
            <p>Un <mark>array indexado</mark> almacena elementos en una lista ordenada con índices numéricos automáticos.  
            Se puede crear con la función <mark>array()</mark> o con corchetes <mark>[]</mark>.</p>

            <pre><code>&lt;?php
$frutas = array("Manzana", "Banana", "Naranja");
$numeros = [10, 20, 30];

echo "Primera fruta: " . $frutas[0] . "&lt;br&gt;";
echo "Segundo número: " . $numeros[1];
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    $frutas = array("Manzana", "Banana", "Naranja");
                    $numeros = [10, 20, 30];
                    echo "Primera fruta: " . $frutas[0] . "<br>";
                    echo "Segundo número: " . $numeros[1];
                ?>
            </div>
        </section>

        <section>
            <h3>Arrays asociativos</h3>
            <p>Un <mark>array asociativo</mark> usa claves de texto en lugar de índices numéricos.  
            Es muy útil cuando quieres acceder a los datos por su nombre o etiqueta.</p>

            <pre><code>&lt;?php
$persona = [
    "nombre" =&gt; "Laura",
    "edad" =&gt; 28,
    "ciudad" =&gt; "Madrid"
];

echo "Nombre: " . $persona["nombre"] . "&lt;br&gt;";
echo "Edad: " . $persona["edad"] . "&lt;br&gt;";
echo "Ciudad: " . $persona["ciudad"];
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    $persona = [
                        "nombre" => "Laura",
                        "edad" => 28,
                        "ciudad" => "Madrid"
                    ];
                    echo "Nombre: " . $persona["nombre"] . "<br>";
                    echo "Edad: " . $persona["edad"] . "<br>";
                    echo "Ciudad: " . $persona["ciudad"];
                ?>
            </div>
        </section>

        <section>
            <h3>Arrays multidimensionales</h3>
            <p>Un <mark>array multidimensional</mark> contiene otros arrays dentro.  
            Se usa para representar estructuras más complejas, como listas de productos, usuarios o tablas de datos.</p>

            <pre><code>&lt;?php
$productos = [
    ["nombre" =&gt; "Teclado", "precio" =&gt; 25],
    ["nombre" =&gt; "Ratón", "precio" =&gt; 15],
    ["nombre" =&gt; "Monitor", "precio" =&gt; 200]
];

echo "Producto: " . $productos[1]["nombre"] . " - Precio: " . $productos[1]["precio"];
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    $productos = [
                        ["nombre" => "Teclado", "precio" => 25],
                        ["nombre" => "Ratón", "precio" => 15],
                        ["nombre" => "Monitor", "precio" => 200]
                    ];
                    echo "Producto: " . $productos[1]["nombre"] . " - Precio: " . $productos[1]["precio"];
                ?>
            </div>
        </section>

        <section>
            <h3>Recorrer arrays con <mark>foreach</mark></h3>
            <p>El bucle <mark>foreach</mark> permite recorrer fácilmente todos los elementos de un array sin preocuparse por los índices.  
            Puede usarse tanto con arrays indexados como asociativos.</p>

            <pre><code>&lt;?php
$colores = ["Rojo", "Verde", "Azul"];
foreach ($colores as $color) {
    echo "Color: $color&lt;br&gt;";
}

$persona = ["nombre" =&gt; "Laura", "edad" =&gt; 28, "ciudad" =&gt; "Madrid"];
foreach ($persona as $clave =&gt; $valor) {
    echo ucfirst($clave) . ": $valor&lt;br&gt;";
}
?&gt;</code></pre>

            <div class="resultado">
                <?php
                    $colores = ["Rojo", "Verde", "Azul"];
                    foreach ($colores as $color) {
                        echo "Color: $color<br>";
                    }

                    echo "<br>";

                    $persona = ["nombre" => "Laura", "edad" => 28, "ciudad" => "Madrid"];
                    foreach ($persona as $clave => $valor) {
                        echo ucfirst($clave) . ": $valor<br>";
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
