<?php
// pruebas.php
// Página: Zona de Pruebas + Ejercicios plegables (15 ejercicios)
// Uso: guardar en tu entorno local. No subir a servidor público.
// -------------------------------------------------------------

// Helper: normalización "moderada" para comparación
function normalize_moderate(string $s): string {
    // convertir todos los retornos a \n
    $s = str_replace(["\r\n", "\r"], "\n", $s);
    // separar por líneas, normalizar cada línea (trim, colapsar espacios, lowercase)
    $lines = preg_split("/\n/", $s);
    $norm_lines = [];
    foreach ($lines as $line) {
        // colapsar múltiples espacios/tabs dentro de la línea
        $l = preg_replace('/\s+/', ' ', trim($line));
        // minusculas (usar mb)
        $l = mb_strtolower($l);
        $norm_lines[] = $l;
    }
    // eliminar línea inicial y final vacías
    while (count($norm_lines) && $norm_lines[0] === '') array_shift($norm_lines);
    while (count($norm_lines) && end($norm_lines) === '') array_pop($norm_lines);
    return implode("\n", $norm_lines);
}

// Helper: ejecutar código PHP del usuario y devolver salida (o error)
function execute_user_code(string $code): string {
    // ejecuta el código y captura la salida. usar eval; recordar usar solo local.
    ob_start();
    try {
        // Se envuelve para evitar problemas si el usuario incluye etiquetas <?php
        // Añadimos seguridad básica: no desactivar. (Usuario es responsable en local).
        eval("?><?php\n" . $code . "\n?>");
    } catch (Throwable $e) {
        echo "ERROR EXCEPCIÓN: " . $e->getMessage();
    } catch (Exception $e) {
        echo "ERROR: " . $e->getMessage();
    }
    $out = ob_get_clean();
    return $out;
}

// Procesar envío de formularios (zona libre o ejercicios)
$submitted_exercise = null;
$submitted_code = '';
$free_code = '';

// Si botón de zona libre
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['free_codigo'])) {
        $free_code = $_POST['free_codigo'];
    }
    // Detectar ejercicio enviado: cada ejercicio enviará campo 'ejercicio_id' con valor 'exN'
    if (isset($_POST['ejercicio_id']) && isset($_POST['codigo_ej'])) {
        $submitted_exercise = $_POST['ejercicio_id'];
        $submitted_code = $_POST['codigo_ej'];
    }
}

// Definición de ejercicios: array con id, título, enunciado, doc, salida_esperada (string)
$exercises = [
    // EJERCICIO 1
    'ex1' => [
        'title' => 'Ejercicio 1 — Variables y salida con echo',
        'statement' => 'Crea dos variables: <mark>$nombre</mark> y <mark>$edad</mark>. Muestra exactamente: <em>Me llamo Ana y tengo 21 años.</em> (sustituye por los valores de las variables).',
        'doc' => 'https://www.php.net/manual/es/language.variables.php',
        'expect' => 'Me llamo Ana y tengo 21 años.'
    ],
    // EJERCICIO 2
    'ex2' => [
        'title' => 'Ejercicio 2 — Operaciones aritméticas',
        'statement' => 'Declara $a = 7 y $b = 3. Calcula suma, resta y multiplicación y muestra una línea con: <em>Suma: 10, Resta: 4, Multiplicación: 21</em>.',
        'doc' => 'https://www.php.net/manual/es/language.operators.arithmetic.php',
        'expect' => 'Suma: 10, Resta: 4, Multiplicación: 21'
    ],
    // EJERCICIO 3
    'ex3' => [
        'title' => 'Ejercicio 3 — Tipos y var_dump',
        'statement' => 'Crea una variable booleana $v = true y una cadena $s = "hola". Usa var_dump para mostrar ambas (en el orden: $v luego $s). Comprueba la salida que var_dump produce.',
        'doc' => 'https://www.php.net/manual/es/function.var-dump.php',
        'expect' => "bool(true)\nstring(4) \"hola\""
    ],
    // EJERCICIO 4
    'ex4' => [
        'title' => 'Ejercicio 4 — Condicional simple (par/impar)',
        'statement' => 'Dado $n = 8, muestra "par" si es par o "impar" si es impar. (la salida esperada aquí es <em>par</em>).',
        'doc' => 'https://www.php.net/manual/es/control-structures.if.php',
        'expect' => 'par'
    ],
    // EJERCICIO 5
    'ex5' => [
        'title' => 'Ejercicio 5 — Condicional compuesto (mayor/menor)',
        'statement' => 'Si $edad >= 18 muestra "Mayor de edad", si no muestra "Menor de edad". Para este ejercicio usa $edad = 17 (salida esperada: "Menor de edad").',
        'doc' => 'https://www.php.net/manual/es/control-structures.if.php',
        'expect' => 'Menor de edad'
    ],
    // EJERCICIO 6
    'ex6' => [
        'title' => 'Ejercicio 6 — Bucle for',
        'statement' => 'Usa un for para imprimir los números del 1 al 5, separados por comas en una sola línea: "1,2,3,4,5".',
        'doc' => 'https://www.php.net/manual/es/control-structures.for.php',
        'expect' => '1,2,3,4,5'
    ],
    // EJERCICIO 7
    'ex7' => [
        'title' => 'Ejercicio 7 — Bucle while',
        'statement' => 'Usa while para contar de 3 a 1 (descendente) y mostrar cada número en línea nueva. Salida esperada (con saltos de línea): "3\\n2\\n1"',
        'doc' => 'https://www.php.net/manual/es/control-structures.while.php',
        'expect' => "3\n2\n1"
    ],
    // EJERCICIO 8
    'ex8' => [
        'title' => 'Ejercicio 8 — break y continue',
        'statement' => 'Reproduce un for($i=1;$i<=6;$i++): si $i==3 usa continue; si $i==5 usa break; imprime los valores restantes en una línea separados por espacio. Salida esperada: "1 2 4".',
        'doc' => 'https://www.php.net/manual/es/control-structures.break.php',
        'expect' => '1 2 4'
    ],
    // EJERCICIO 9
    'ex9' => [
        'title' => 'Ejercicio 9 — Arrays indexados',
        'statement' => 'Crea $frutas = ["pera","manzana","uvas"]; muestra la segunda fruta. Salida esperada: "manzana".',
        'doc' => 'https://www.php.net/manual/es/language.types.array.php',
        'expect' => 'manzana'
    ],
    // EJERCICIO 10
    'ex10' => [
        'title' => 'Ejercicio 10 — Arrays asociativos + foreach',
        'statement' => 'Crea $p = ["nombre"=>"Luis","edad"=>30]; usa foreach para mostrar: "Nombre: Luis, Edad: 30".',
        'doc' => 'https://www.php.net/manual/es/control-structures.foreach.php',
        'expect' => 'Nombre: Luis, Edad: 30'
    ],
    // EJERCICIO 11
    'ex11' => [
        'title' => 'Ejercicio 11 — Fechas básicas (DateTime)',
        'statement' => 'Crea $d = new DateTime("2025-10-28"); muestra $d->format("d/m/Y"). Salida esperada: "28/10/2025".',
        'doc' => 'https://www.php.net/manual/es/class.datetime.php',
        'expect' => '28/10/2025'
    ],
    // EJERCICIO 12
    'ex12' => [
        'title' => 'Ejercicio 12 — Diferencia entre fechas',
        'statement' => 'Calcula días entre "2025-10-01" y "2025-10-28" con date_diff y muestra el total de días (%a). Salida esperada: "27".',
        'doc' => 'https://www.php.net/manual/es/function.date-diff.php',
        'expect' => '27'
    ],
    // EJERCICIO 13
    'ex13' => [
        'title' => 'Ejercicio 13 — Funciones definidas por el usuario',
        'statement' => 'Crea una función doble($n) que devuelva $n*2; llama a doble(5) y muestra el resultado (esperado: "10").',
        'doc' => 'https://www.php.net/manual/es/functions.user-defined.php',
        'expect' => '10'
    ],
    // EJERCICIO 14
    'ex14' => [
        'title' => 'Ejercicio 14 — include / require (simulado)',
        'statement' => 'Simula incluir un archivo que contiene echo "CABECERA"; (no hagas include real). Debes mostrar exactamente: "CABECERA - CUERPO".',
        'doc' => 'https://www.php.net/manual/es/function.include.php',
        'expect' => 'CABECERA - CUERPO'
    ],
    // EJERCICIO 15
    'ex15' => [
        'title' => 'Ejercicio 15 — Integrador (arrays + función + fecha)',
        'statement' => 'Crea una función que reciba un array de nombres y muestre, por cada nombre, "Nombre - fecha", usando la fecha actual en formato d/m/Y. Para la comparación, asume que ejecutarás con la fecha actual real. Ejemplo de salida para ["Ana","Luis"] si hoy fuera 28/10/2025: "Ana - 28/10/2025\\nLuis - 28/10/2025" (cada entrada en línea nueva).',
        'doc' => 'https://www.php.net/manual/es/book.datetime.php',
        // No ponemos expect fijo; la verificación usará la salida generada esperada en base a la fecha actual
        'expect' => null
    ],
];

// Si se ejecuta un ejercicio: calcular salida y comparación
$exercise_result = null; // array with keys: out, expected, correct (bool)
if ($submitted_exercise !== null) {
    $user_code = $submitted_code;
    // Ejecutar
    $out = execute_user_code($user_code);
    // Determinar expected (especial para ex15)
    $expected = $exercises[$submitted_exercise]['expect'] ?? '';
    if ($submitted_exercise === 'ex15') {
        // construir expected dinámico: vamos a suponer que el enunciado pide usar $nombres = ["Ana","Luis"];
        // Para verificar, aceptaremos cualquier salida que tenga el formato "Nombre - dd/mm/YYYY" por línea,
        // y que contenga los mismos nombres (en orden). Pero para simplicidad, también permitimos que el alumno
        // use cualquier lista: compararemos solo la estructura de fecha por línea.
        // Implementación simple: si todas las líneas terminan con la fecha actual, consideramos correcto.
        $today = (new DateTime())->format('d/m/Y');
        // normalizar salida por líneas
        $out_lines = preg_split("/\r\n|\n|\r/", trim($out));
        $ok = true;
        if (count($out_lines) < 1) $ok = false;
        else {
            foreach ($out_lines as $ln) {
                $ln = trim($ln);
                if ($ln === '') { $ok = false; break; }
                // comprobar que hay un " - " y la parte derecha es la fecha de hoy (formato d/m/Y)
                $parts = explode(' - ', $ln);
                if (count($parts) < 2) { $ok = false; break; }
                $fecha_part = end($parts);
                if ($fecha_part !== $today) { $ok = false; break; }
            }
        }
        $exercise_result = ['out' => $out, 'expected' => "Cada línea debe terminar con $today", 'correct' => $ok];
    } else {
        // Normal comparison: moderate normalization
        $norm_out = normalize_moderate($out);
        $norm_expected = normalize_moderate((string)$expected);
        $correct = ($norm_out === $norm_expected);
        $exercise_result = ['out' => $out, 'expected' => $expected, 'correct' => $correct];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Zona de Pruebas PHP — Ejercicios</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        /* Estilos coherentes con los puntos anteriores */
        body { margin:0; padding:0; font-family: "Segoe UI", Arial, sans-serif; background:#f7f7f7; color:#333; line-height:1.6; }
        header { background:#333; padding:15px 0; box-shadow:0 2px 5px rgba(0,0,0,0.2); }
        .navegacion ul { list-style:none; margin:0; padding:0; display:flex; justify-content:center; flex-wrap:wrap; }
        .navegacion ul li { margin:0 12px; }
        .navegacion ul li a { color:white; text-decoration:none; font-weight:bold; }
        .navegacion ul li a:hover { color:#ffd700; text-decoration:underline; }
        main.contenido { max-width:1100px; margin:30px auto; background:#fff; padding:26px; border-radius:10px; box-shadow:0 3px 10px rgba(0,0,0,0.1); }
        h1 { color:#2b2b2b; border-left:5px solid #333; padding-left:10px; }
        p { margin-bottom:12px; text-align:justify; }
        textarea { width:100%; min-height:160px; font-family:Consolas,monospace; font-size:14px; padding:10px; border-radius:8px; border:1px solid #ccc; background:#f8f8f8; resize:vertical; }
        .boton { background:#0078d7; color:white; border:none; padding:10px 18px; border-radius:6px; cursor:pointer; }
        .boton:hover { background:#005fa3; }
        .salida { background:#fafafa; border-left:5px solid #0078d7; padding:12px 16px; border-radius:6px; font-family:Consolas,monospace; white-space:pre-wrap; margin-top:8px; }
        details { margin:14px 0; border:1px solid #e0e0e0; border-radius:8px; padding:8px 12px; background:#fff; }
        summary { font-weight:600; cursor:pointer; }
        .meta { font-size:0.9em; color:#555; margin-bottom:8px; }
        .doc-link { font-size:0.9em; margin-left:6px; }
        .expected { font-size:0.95em; margin-top:8px; color:#222; }
        footer { background:#333; color:white; text-align:center; padding:12px 0; margin-top:20px; font-size:0.9em; }
        mark { background:#ffe66d; padding:2px 5px; border-radius:3px; }
        .ejecucion-layout { display:flex; flex-direction:column; gap:10px; }
        @media (min-width:900px) {
            .ejecucion-layout { flex-direction:row; }
            .ejecucion-layout textarea, .ejecucion-layout .salida { width:48%; }
        }
        .result-flag { margin-top:8px; font-weight:700; }
    </style>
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
        <h1>Zona de Pruebas PHP</h1>
        <p>Área libre para ejecutar fragmentos de código (arriba) y ejercicios guiados (abajo). Recuerda usar esto <strong>solo</strong> en un entorno local.</p>

        <!-- ZONA LIBRE DE EJECUCIÓN -->
        <section>
            <h2>Zona libre</h2>
            <form method="post">
                <label for="free_codigo"><strong>Escribe tu código PHP (sin etiquetas &lt;?php ?&gt; necesarias):</strong></label><br>
                <textarea id="free_codigo" name="free_codigo" placeholder="Ejemplo: echo 'Hola mundo!';"><?php echo htmlspecialchars($free_code); ?></textarea><br>
                <button type="submit" class="boton">Ejecutar código (Zona libre)</button>
            </form>

            <?php
            // Si se ha enviado zona libre, ejecutar y mostrar
            if (!empty($free_code)) {
                $out = execute_user_code($free_code);
                echo '<div class="salida"><strong>Salida (Zona libre):</strong><br><br>' . htmlspecialchars($out) . '</div>';
            } else {
                echo '<div class="salida"><em>La salida aparecerá aquí al ejecutar código.</em></div>';
            }
            ?>
        </section>

        <hr style="margin:18px 0; border:none; border-top:1px solid #eee;">

        <section>
            <h2>Ejercicios prácticos (plegables)</h2>
            <p>Cada ejercicio contiene un enunciado, enlace a la documentación oficial de PHP y una zona para escribir y ejecutar tu solución. Pulsa en el enunciado para desplegar.</p>

            <!-- LOOP: crear cada detalle por ejercicio -->
            <?php
            $i = 1;
            foreach ($exercises as $id => $ex) {
                // si el usuario ha enviado este ejercicio, rellenar el textarea con su código
                $user_code_val = '';
                if ($submitted_exercise === $id) {
                    $user_code_val = htmlspecialchars($submitted_code);
                }
                // mostrar expected; para ex15 lo construimos dinámicamente
                $expected_display = $ex['expect'];
                if ($id === 'ex15') {
                    $expected_display = "Cada línea debe terminar con la fecha actual (dd/mm/YYYY).";
                }
                echo "<!-- EJERCICIO {$i} -->\n";
                echo "<details>\n";
                echo "<summary>{$i}. {$ex['title']}</summary>\n";
                echo "<div class='meta'>{$ex['statement']} <span class='doc-link'>(<a href='{$ex['doc']}' target='_blank'>Documentación</a>)</span></div>\n";

                // Formulario por ejercicio: textarea + submit, con hidden ejercicio_id
                echo "<form method='post'>\n";
                echo "<input type='hidden' name='ejercicio_id' value='{$id}'>\n";
                echo "<div class='ejecucion-layout'>\n";
                echo "<div>\n";
                echo "<label><strong>Tu código:</strong></label><br>\n";
                // placeholder con pequeño template según tipo de ejercicio
                $placeholder = '';
                switch ($id) {
                    case 'ex1':
                        $placeholder = '$nombre = "Ana"; $edad = 21; echo "Me llamo $nombre y tengo $edad años.";';
                        break;
                    case 'ex2':
                        $placeholder = '$a = 7; $b = 3; echo "Suma: " . ($a+$b) . ", Resta: " . ($a-$b) . ", Multiplicación: " . ($a*$b);';
                        break;
                    case 'ex3':
                        $placeholder = '$v = true; $s = "hola"; var_dump($v); var_dump($s);';
                        break;
                    case 'ex4':
                        $placeholder = '$n = 8; if ($n % 2 == 0) echo "par"; else echo "impar";';
                        break;
                    case 'ex5':
                        $placeholder = '$edad = 17; if ($edad >= 18) echo "Mayor de edad"; else echo "Menor de edad";';
                        break;
                    case 'ex6':
                        $placeholder = 'for ($i=1;$i<=5;$i++){ echo $i; if ($i<5) echo ","; }';
                        break;
                    case 'ex7':
                        $placeholder = '$c=3; while($c>0){ echo $c . "\n"; $c--; }';
                        break;
                    case 'ex8':
                        $placeholder = 'for($i=1;$i<=6;$i++){ if($i==3) continue; if($i==5) break; echo $i . " "; }';
                        break;
                    case 'ex9':
                        $placeholder = '$frutas = ["pera","manzana","uvas"]; echo $frutas[1];';
                        break;
                    case 'ex10':
                        $placeholder = '$p = ["nombre"=>"Luis","edad"=>30]; echo "Nombre: " . $p["nombre"] . ", Edad: " . $p["edad"];';
                        break;
                    case 'ex11':
                        $placeholder = '$d = new DateTime("2025-10-28"); echo $d->format("d/m/Y");';
                        break;
                    case 'ex12':
                        $placeholder = '$d1 = date_create("2025-10-01"); $d2 = date_create("2025-10-28"); $diff = date_diff($d1,$d2); echo $diff->format("%a");';
                        break;
                    case 'ex13':
                        $placeholder = 'function doble($n){ return $n*2; } echo doble(5);';
                        break;
                    case 'ex14':
                        $placeholder = '// Simular include: echo "CABECERA"; echo " - CUERPO";';
                        break;
                    case 'ex15':
                        $placeholder = '$nombres = ["Ana","Luis"]; foreach($nombres as $nom){ echo $nom . " - " . (new DateTime())->format("d/m/Y") . "\n"; }';
                        break;
                }
                echo "<textarea name='codigo_ej' placeholder='".htmlspecialchars($placeholder)."'>".($user_code_val)."</textarea>\n";
                echo "<br><button type='submit' class='boton'>Ejecutar ejercicio</button>\n";
                echo "</div>\n"; // fin primera columna

                // Segunda columna: salida esperada + resultado (si se ejecutó)
                echo "<div>\n";
                echo "<div class='expected'><strong>Salida esperada:</strong><br>" . nl2br(htmlspecialchars((string)$expected_display)) . "</div>\n";
                // Mostrar resultado si este ejercicio fue el enviado
                if ($submitted_exercise === $id && $exercise_result !== null) {
                    // mostrar salida bruta
                    echo "<div class='salida' style='margin-top:10px;'><strong>Salida del alumno:</strong><br><br>" . htmlspecialchars($exercise_result['out']) . "</div>\n";
                    $res_text = $exercise_result['correct'] ? 'Correcto' : 'Incorrecto';
                    echo "<div class='result-flag'>Resultado: {$res_text}</div>\n";
                    // para depuración ofrecer normalizaciones (oculto pero útil)
                    echo "<div style='font-size:0.85em;color:#666;margin-top:6px;'>Normalización comparada (moderada) aplicada.</div>\n";
                } else {
                    echo "<div class='salida' style='margin-top:10px;'><em>Ejecuta el ejercicio para ver la salida aquí.</em></div>\n";
                }
                echo "</div>\n"; // fin segunda columna

                echo "</div>\n"; // fin ejecucion-layout
                echo "</form>\n";
                echo "</details>\n";
                echo "<!-- FIN EJERCICIO {$i} -->\n\n";
                $i++;
            }
            ?>
        </section>
    </main>

    <footer>
        Repaso de PHP / Unidad 2 | <?php echo date("d/m/Y"); ?>
    </footer>
</body>
</html>