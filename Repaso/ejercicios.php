<?php
/*
  ejercicios_avanzados.php
  ------------------------
  Contenido: 36 ejercicios resueltos (práctica avanzada), con comentarios en el código.
  Qué encontrarás (lista de temas, escrita de forma similar a cómo aparecen más abajo):
    1. Variables y echo
    2. Aritmética y formato de floats
    3. Tipos y gettype
    4. If / ternario
    5. Switch avanzado
    6. For (suma)
    7. For con paso e implode
    8. While (factorial iterativo)
    9. Do-while ejemplo
   10. Foreach asociativo
   11. array_map
   12. array_filter
   13. array_reduce
   14. Arrays multidimensionales
   15. usort con comparación personalizada
   16. array_column y array_sum
   17. array_merge_recursive (combinar)
   18. Funciones con parámetros por defecto
   19. Funciones anónimas y call_user_func
   20. Recursión (factorial recursivo)
   21. Generadores (yield)
   22. DateTime: creación y formato
   23. DateTime: date_diff y días entre fechas
   24. DateTime: modify y DateInterval
   25. Strings y regex (validar email)
   26. JSON encode / decode
   27. serialize / unserialize
   28. Manejo de excepciones (try/catch)
   29. Programación orientada a objetos: clase simple
   30. Métodos estáticos y propiedades estáticas
   31. Closures con use
   32. Array de objetos y ordenar por propiedad
   33. array_map con closure usando use
   34. Listar archivos con glob (lectura, no escritura)
   35. Medir tiempo (microtime) para una operación
   36. Declaraciones de tipos y return types
*/

echo "<!doctype html><html><head><meta charset='utf-8'><title>Ejercicios Avanzados - Resueltos</title>";
echo "<style>body{font-family:Arial,Helvetica,sans-serif;background:#f5f7fb;color:#111;padding:18px}pre{background:#fff;border:1px solid #e0e0e0;padding:12px;border-radius:6px}hr{border:none;border-top:1px solid #ddd;margin:18px 0}</style>";
echo "</head><body>";
echo "<h1>Ejercicios avanzados resueltos (salida compacta)</h1>";
echo "<p>Solo se muestran los resultados identificados por 'Exercise N:'. Lee los comentarios en el código para saber qué se prueba en cada bloque.</p><hr>";

/* --------------------------------------------------------------------------
   EJERCICIO 1
   Variables simples y concatenación
   -------------------------------------------------------------------------- */
{
    // Se usan variables y echo concatenado/interpolado
    $nombre = "Ana";
    $edad = 21;
    $res = "Me llamo $nombre y tengo $edad años.";
    echo "<div><strong>Exercise 1:</strong> " . $res . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 2
   Aritmética y formateo de float con number_format
   -------------------------------------------------------------------------- */
{
    $a = 7.3456;
    $b = 2.1;
    $suma = $a + $b;
    $prod = $a * $b;
    $res = "Suma: " . number_format($suma, 2) . ", Producto: " . number_format($prod, 2);
    echo "<div><strong>Exercise 2:</strong> " . $res . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 3
   Tipos y gettype
   -------------------------------------------------------------------------- */
{
    $v1 = 42;
    $v2 = 3.14;
    $v3 = "hola";
    $res = gettype($v1) . "," . gettype($v2) . "," . gettype($v3);
    echo "<div><strong>Exercise 3:</strong> " . $res . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 4
   If y operador ternario
   -------------------------------------------------------------------------- */
{
    $n = 5;
    $res = ($n % 2 === 0) ? "par" : "impar";
    echo "<div><strong>Exercise 4:</strong> " . $res . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 5
   Switch con casos múltiples y return pattern
   -------------------------------------------------------------------------- */
{
    $code = 200;
    switch (true) {
        case ($code >= 200 && $code < 300):
            $res = "Success";
            break;
        case ($code >= 400 && $code < 500):
            $res = "Client Error";
            break;
        default:
            $res = "Other";
    }
    echo "<div><strong>Exercise 5:</strong> " . $res . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 6
   For para sumar 1..100
   -------------------------------------------------------------------------- */
{
    $sum = 0;
    for ($i = 1; $i <= 100; $i++) {
        $sum += $i;
    }
    echo "<div><strong>Exercise 6:</strong> " . $sum . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 7
   For con paso y uso de implode para salida
   -------------------------------------------------------------------------- */
{
    $arr = [];
    for ($i = 0; $i <= 10; $i += 2) {
        $arr[] = $i;
    }
    echo "<div><strong>Exercise 7:</strong> " . implode(",", $arr) . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 8
   While para calcular factorial iterativo (5!)
   -------------------------------------------------------------------------- */
{
    $n = 5;
    $fact = 1;
    $i = 1;
    while ($i <= $n) {
        $fact *= $i;
        $i++;
    }
    echo "<div><strong>Exercise 8:</strong> " . $fact . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 9
   Do-while: ejecutar al menos una vez
   -------------------------------------------------------------------------- */
{
    $x = 0;
    $out = [];
    do {
        $out[] = $x;
        $x++;
    } while ($x < 3);
    echo "<div><strong>Exercise 9:</strong> " . implode(",", $out) . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 10
   Foreach con array asociativo
   -------------------------------------------------------------------------- */
{
    $persona = ["nombre" => "Luis", "edad" => 30, "ciudad" => "Valencia"];
    $parts = [];
    foreach ($persona as $k => $v) {
        $parts[] = ucfirst($k) . ":" . $v;
    }
    echo "<div><strong>Exercise 10:</strong> " . implode(", ", $parts) . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 11
   array_map: transformar todos los elementos
   -------------------------------------------------------------------------- */
{
    $nombres = ["ana", "LUIS", "María"];
    $norm = array_map(function($s){ return ucfirst(strtolower($s)); }, $nombres);
    echo "<div><strong>Exercise 11:</strong> " . implode(",", $norm) . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 12
   array_filter: filtrar números pares
   -------------------------------------------------------------------------- */
{
    $nums = range(1, 10);
    $pares = array_filter($nums, function($n){ return $n % 2 === 0; });
    echo "<div><strong>Exercise 12:</strong> " . implode(",", $pares) . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 13
   array_reduce: producto de un array
   -------------------------------------------------------------------------- */
{
    $vals = [2, 3, 4];
    $prod = array_reduce($vals, function($carry, $item){ return $carry * $item; }, 1);
    echo "<div><strong>Exercise 13:</strong> " . $prod . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 14
   Array multidimensional (tabla productos) y acceso
   -------------------------------------------------------------------------- */
{
    $productos = [
        ["id"=>1,"nombre"=>"Teclado","precio"=>25],
        ["id"=>2,"nombre"=>"Ratón","precio"=>15],
        ["id"=>3,"nombre"=>"Monitor","precio"=>200],
    ];
    $res = $productos[2]['nombre'] . " - " . $productos[2]['precio'];
    echo "<div><strong>Exercise 14:</strong> " . $res . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 15
   usort: ordenar por precio (ascendente)
   -------------------------------------------------------------------------- */
{
    $items = [
        ["nombre"=>"A","precio"=>50],
        ["nombre"=>"B","precio"=>20],
        ["nombre"=>"C","precio"=>75],
    ];
    usort($items, function($a,$b){ return $a['precio'] <=> $b['precio']; });
    $order = array_map(function($it){ return $it['nombre']."(".$it['precio'].")"; }, $items);
    echo "<div><strong>Exercise 15:</strong> " . implode(",", $order) . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 16
   array_column + array_sum: sumar precios
   -------------------------------------------------------------------------- */
{
    $cart = [
        ["nombre"=>"X","precio"=>10],
        ["nombre"=>"Y","precio"=>15],
        ["nombre"=>"Z","precio"=>5],
    ];
    $precios = array_column($cart, 'precio');
    echo "<div><strong>Exercise 16:</strong> " . array_sum($precios) . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 17
   array_merge_recursive: combinar arrays con claves repetidas
   -------------------------------------------------------------------------- */
{
    $a = ["k" => [1,2], "a" => 10];
    $b = ["k" => [3], "b" => 20];
    $m = array_merge_recursive($a, $b);
    // Mostrar longitud del subarray 'k' y suma a+b
    $res = count($m['k']) . " items; sumab=" . ($m['a'] ?? 0) . "+" . ($m['b'] ?? 0);
    echo "<div><strong>Exercise 17:</strong> " . $res . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 18
   Función con parámetros por defecto y type hints (sin return type)
   -------------------------------------------------------------------------- */
{
    function saludo($nombre="Mundo", int $veces = 1) {
        $out = [];
        for ($i=0;$i<$veces;$i++) $out[] = "Hola " . $nombre;
        return implode(" | ", $out);
    }
    echo "<div><strong>Exercise 18:</strong> " . saludo("Eva", 2) . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 19
   Funciones anónimas y call_user_func
   -------------------------------------------------------------------------- */
{
    $f = function($x){ return $x * $x; };
    $res = call_user_func($f, 6);
    echo "<div><strong>Exercise 19:</strong> " . $res . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 20
   Recursión: factorial recursivo
   -------------------------------------------------------------------------- */
{
    function fact_rec($n){ return ($n<=1) ? 1 : $n * fact_rec($n-1); }
    echo "<div><strong>Exercise 20:</strong> " . fact_rec(6) . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 21
   Generadores (yield) para un rango
   -------------------------------------------------------------------------- */
{
    function genRange($start, $end) {
        for ($i=$start; $i<=$end; $i++) yield $i;
    }
    $vals = [];
    foreach (genRange(1,5) as $v) $vals[] = $v;
    echo "<div><strong>Exercise 21:</strong> " . implode(",", $vals) . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 22
   DateTime: creación y formato
   -------------------------------------------------------------------------- */
{
    $d = new DateTime("2025-10-28 14:30:00");
    echo "<div><strong>Exercise 22:</strong> " . $d->format("d/m/Y H:i") . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 23
   DateTime: date_diff, días entre fechas
   -------------------------------------------------------------------------- */
{
    $a = date_create("2025-10-01");
    $b = date_create("2025-10-28");
    $diff = date_diff($a,$b);
    echo "<div><strong>Exercise 23:</strong> " . $diff->format("%a") . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 24
   DateTime: modify y DateInterval
   -------------------------------------------------------------------------- */
{
    $dt = new DateTime("2025-01-01");
    $dt->modify("+45 days");
    $dt->add(new DateInterval("P1M")); // +1 mes
    echo "<div><strong>Exercise 24:</strong> " . $dt->format("d/m/Y") . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 25
   Strings y regex: validar email simple
   -------------------------------------------------------------------------- */
{
    $email = "usuario@example.com";
    $ok = filter_var($email, FILTER_VALIDATE_EMAIL) ? "valid" : "invalid";
    echo "<div><strong>Exercise 25:</strong> " . $ok . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 26
   JSON encode/decode
   -------------------------------------------------------------------------- */
{
    $data = ["user"=>"ana","roles"=>["admin","editor"]];
    $json = json_encode($data);
    $decoded = json_decode($json, true);
    echo "<div><strong>Exercise 26:</strong> " . ($decoded['user'] ?? '') . " | " . implode(",", $decoded['roles']) . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 27
   serialize / unserialize
   -------------------------------------------------------------------------- */
{
    $obj = ["x"=>1,"y"=>2];
    $s = serialize($obj);
    $u = unserialize($s);
    echo "<div><strong>Exercise 27:</strong> " . ($u['x'] + $u['y']) . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 28
   Manejo de excepciones (try / catch)
   -------------------------------------------------------------------------- */
{
    $out = '';
    try {
        if (rand(0,10) > 20) throw new Exception("error improbable");
        $out = "no exception";
    } catch (Exception $e) {
        $out = "caught: ".$e->getMessage();
    }
    echo "<div><strong>Exercise 28:</strong> " . $out . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 29
   Clase simple (POO) - definición e instanciación
   -------------------------------------------------------------------------- */
{
    class Persona {
        public $nombre;
        public $edad;
        public function __construct($n,$e){ $this->nombre=$n; $this->edad=$e; }
        public function saludar(){ return "Hola soy ".$this->nombre; }
    }
    $p = new Persona("Carlos", 35);
    echo "<div><strong>Exercise 29:</strong> " . $p->saludar() . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 30
   Métodos y propiedades estáticas
   -------------------------------------------------------------------------- */
{
    class Contador {
        public static $c = 0;
        public static function inc(){ self::$c++; return self::$c; }
    }
    Contador::inc(); Contador::inc();
    echo "<div><strong>Exercise 30:</strong> " . Contador::$c . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 31
   Closure con 'use' para fijar variable externa
   -------------------------------------------------------------------------- */
{
    $mult = 3;
    $f = function($x) use ($mult){ return $x * $mult; };
    echo "<div><strong>Exercise 31:</strong> " . $f(7) . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 32
   Array de objetos y ordenar por propiedad
   -------------------------------------------------------------------------- */
{
    $people = [
        (object)["name"=>"Ana","age"=>28],
        (object)["name"=>"Luis","age"=>22],
        (object)["name"=>"Zoe","age"=>30],
    ];
    usort($people, function($a,$b){ return $a->age <=> $b->age; });
    $names = array_map(function($o){ return $o->name; }, $people);
    echo "<div><strong>Exercise 32:</strong> " . implode(",", $names) . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 33
   array_map con closure que usa variable externa (use)
   -------------------------------------------------------------------------- */
{
    $add = 5;
    $nums = [1,2,3];
    $res = array_map(function($n) use ($add){ return $n + $add; }, $nums);
    echo "<div><strong>Exercise 33:</strong> " . implode(",", $res) . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 34
   Listar archivos con glob (solo lectura)
   -------------------------------------------------------------------------- */
{
    $files = glob(__DIR__ . "/*");
    $count = 0;
    foreach ($files as $f) {
        if (is_file($f)) $count++;
    }
    echo "<div><strong>Exercise 34:</strong> archivos_en_carpeta=" . $count . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 35
   Medir tiempo de ejecución con microtime
   -------------------------------------------------------------------------- */
{
    $t0 = microtime(true);
    $s = 0;
    for ($i=0;$i<100000;$i++) $s += $i;
    $t1 = microtime(true);
    $elapsed = round(($t1 - $t0) * 1000, 2); // ms
    echo "<div><strong>Exercise 35:</strong> tiempo_ms=" . $elapsed . "</div>";
}

/* --------------------------------------------------------------------------
   EJERCICIO 36
   Declaraciones de tipos (scalar type hints y return type)
   -------------------------------------------------------------------------- */
{
    function suma_ints(int $a, int $b): int { return $a + $b; }
    $res = suma_ints(3,4);
    echo "<div><strong>Exercise 36:</strong> " . $res . "</div>";
}

/* FIN */
echo "<hr><div style='font-size:0.9em;color:#555'>Archivo: ejercicios_avanzados.php — 36 ejercicios resueltos. Comentarios en el código explican qué se usa en cada bloque.</div>";
echo "</body></html>";
