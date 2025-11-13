<?php
// ===============================
//  PROYECTO: LAS CABRAS DE SATURNO
// ===============================
//
// Contexto: La colonia Capra Majoris, en los anillos de Saturno,
// ha sido impactada por bolas de queso ardiente procedentes del
// cinturón de Meteorquesos. Este programa ayudará a los técnicos
// a analizar los daños y calcular las pérdidas (y ganancias).
//
// Simbología del mapa ($capraMajoris):
// "0" -> terreno rocoso
// "~" -> atmósfera de metano
// "C" -> zona habitada (corrales de cabras)
//
// Los impactos se almacenan en el array $impacts
// como coordenadas [fila, columna].
//
// =========================================
// MAPA ORIGINAL DE CAPRA MAJORIS
// =========================================
$capraMajoris = [
    ['~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~'],
    ['~','~','~','~','~','0','0','C','0','C','0','0','C','0','~','~','~','~','~','~','~','~','~','~'],
    ['~','~','~','0','0','0','0','0','0','0','0','0','0','~','~','~','~','~','~','~','~','~','~','~'],
    ['~','~','~','0','0','0','0','0','0','C','0','0','0','0','C','0','~','~','~','~','~','~','~','~'],
    ['~','~','~','~','~','0','0','0','0','0','C','C','0','~','~','~','~','~','~','~','~','~','~','~'],
    ['~','~','~','~','~','~','0','0','0','0','0','C','0','0','C','C','C','0','~','~','~','~','~','~'],
    ['~','~','0','0','0','C','0','C','C','0','0','0','0','0','0','0','C','0','0','0','C','0','0','~'],
    ['~','~','~','~','~','~','0','0','C','0','0','0','C','0','0','0','0','0','0','C','0','0','0','~'],
    ['~','~','~','~','~','~','~','~','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','~'],
    ['~','~','~','~','~','0','0','C','0','0','0','0','0','~','~','~','~','~','~','~','~','~','~','~'],
    ['~','~','~','~','~','0','0','0','0','0','C','0','0','0','0','0','0','0','0','0','0','0','~','~','~'],
    ['~','~','~','0','0','0','0','0','0','0','C','0','0','0','0','0','0','0','0','0','~','~','~','~','~'],
    ['~','0','0','0','0','0','0','0','0','C','0','0','0','C','0','0','0','0','0','C','0','~','~','~'],
    ['~','~','~','~','~','~','~','~','~','0','0','0','0','C','0','0','~','~','~','~','~','~','~','~'],
    ['~','~','~','~','~','~','~','~','~','0','0','0','C','C','C','0','0','C','0','0','0','~','~','~'],
    ['~','~','~','~','0','C','C','0','0','C','0','0','0','C','0','0','0','0','~','~','~','~','~','~'],
    ['~','~','~','~','~','~','~','~','~','~','~','0','C','0','0','0','~','~','~','~','~','~','~','~'],
    ['~','~','~','~','~','~','~','~','0','0','0','C','0','0','0','0','0','C','0','C','0','0','0','~'],
    ['~','~','~','0','C','0','0','0','0','0','0','0','0','C','0','0','0','~','~','~','~','~','~','~'],
    ['~','~','~','~','~','~','~','~','~','0','0','0','C','0','0','C','0','~','~','~','~','~','~','~'],
    ['~','~','~','~','0','0','0','0','C','0','0','0','0','C','0','~','~','~','~','~','~','~','~','~'],
    ['~','0','0','0','0','0','0','0','0','0','0','C','0','0','0','0','0','0','~','~','~','~','~','~'],
    ['~','~','~','~','~','0','0','0','0','0','C','0','0','0','~','~','~','~','~','~','~','~','~','~'],
    ['~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~','~']
];

$impacts = [
    [20, 4],
    [2, 13],
    [13, 12],
    [3, 17],
    [2, 13],
    [5, 19],
    [6, 18],
    [5, 2],
    [20, 13],
    [9, 7],
    [5, 9],
    [15, 16],
    [16, 13],
    [16, 9],
    [16, 0],
    [3, 19],
    [19, 8],
    [1, 16],
    [18, 4],
    [21, 23],
    [7, 17],
    [22, 15],
    [21, 6],
    [14, 8],
    [12, 23],
    [7, 7],
    [22, 4],
    [3, 21],
    [2, 3],
    [8, 11],
    [0, 4],
    [7, 21],
    [11, 4],
    [7, 15],
    [6, 17],
    [5, 19],
    [4, 19],
    [4, 7],
    [23, 21],
    [15, 20],
    [2, 9],
    [21, 2],
    [1, 13],
    [7, 10],
    [21, 5],
    [13, 17],
    [2, 14],
    [11, 14],
    [22, 17],
    [18, 22],
    [2, 23],
    [3, 1],
    [18, 6],
    [17, 12],
    [18, 18],
    [20, 2],
    [3, 14],
    [11, 21],
    [6, 5],
    [6, 2],
    [12, 23],
    [18, 18],
    [21, 6],
    [10, 12],
    [5, 4],
    [16, 19],
    [8, 10],
    [12, 21],
    [15, 1],
    [20, 14],
    [3, 20],
    [6, 19],
    [20, 13],
    [15, 4],
    [10, 2],
    [5, 16],
    [20, 1],
    [12, 13],
    [11, 5],
    [12, 14],
    [8, 3],
    [6, 8],
    [19, 7],
    [16, 9],
    [13, 20],
    [3, 5],
    [1, 0],
    [20, 14],
    [12, 21],
    [12, 16],
    [15, 7],
    [9, 1],
    [1, 18],
    [20, 6],
    [8, 6],
    [22, 1],
    [10, 22],
    [19, 19],
    [7, 16],
    [8, 8],
];

function mostrarMapa($array) {
    foreach ($array as $fila) {
        foreach ($fila as $columna) {
            echo $columna . " ";
        }
        echo "<br>";
    }
}

echo "<h3>Mapa original de Capra Majoris</h3>";
mostrarMapa($capraMajoris);

function aplicarImpactos($mapa, $impactos) {
    foreach ($impactos as $impacto) {
        $fila = $impacto[0];
        $columna = $impacto[1];
        if ($mapa[$fila][$columna] == 'C') {
            $mapa[$fila][$columna] = 'Q';
        }
    }
    return $mapa;
}

$nuevoMapa = aplicarImpactos($capraMajoris, $impacts);
echo "<hr><h3>Mapa tras los impactos de queso</h3>";
mostrarMapa($nuevoMapa);

function contarCabrasAfectadas($mapa) {
    $totalCabras = 0;
    foreach ($mapa as $fila) {
        foreach ($fila as $columna) {
            if ($columna == 'Q') {
                $totalCabras += 3000;
            }
        }
    }
    return $totalCabras;
}

$cabrasAfectadas = contarCabrasAfectadas($nuevoMapa);
$litrosDesodorante = ($cabrasAfectadas * 10) / 1000;
echo "<hr><h3>Cabras afectadas: $cabrasAfectadas</h3>";
echo "<h3>Litros de desodorante necesarios: $litrosDesodorante L</h3>";

function aplicarImpactosAvanzado($mapa, $impactos) {
    foreach ($impactos as $impacto) {
        $fila = $impacto[0];
        $columna = $impacto[1];
        if ($mapa[$fila][$columna] == 'C') {
            $mapa[$fila][$columna] = 'Q';
        } elseif ($mapa[$fila][$columna] == '0') {
            $mapa[$fila][$columna] = 'X';
        } elseif ($mapa[$fila][$columna] == '~') {
            $mapa[$fila][$columna] = 'S';
        }
    }
    return $mapa;
}

$mapaAvanzado = aplicarImpactosAvanzado($capraMajoris, $impacts);
echo "<hr><h3>Mapa con símbolos de zonas afectadas</h3>";
mostrarMapa($mapaAvanzado);

function calcularDanoTotal($mapa) {
    $danoTotal = 0;
    foreach ($mapa as $fila) {
        foreach ($fila as $columna) {
            if ($columna == 'Q') {
                $danoTotal += 250000;
            } elseif ($columna == 'X') {
                $danoTotal += 75000;
            }
        }
    }
    return $danoTotal;
}

$dano = calcularDanoTotal($mapaAvanzado);
echo "<hr><h3>Daño total estimado: €$dano</h3>";

function contarAtmosferaPresente($mapa) {
    $presente = 0;
    foreach ($mapa as $fila) {
        foreach ($fila as $columna) {
            if ($columna == '~' || $columna == 'S') {
                $presente++;
            }
        }
    }
    return $presente;
}

function contarAtmosferaAfectada($mapa) {
    $afectada = 0;
    foreach ($mapa as $fila) {
        foreach ($fila as $columna) {
            if ($columna == 'S') {
                $afectada++;
            }
        }
    }
    return $afectada;
}

$presente = contarAtmosferaPresente($mapaAvanzado);
$afectada = contarAtmosferaAfectada($mapaAvanzado);
echo "<hr><h3>Atmósfera presente: $presente km²</h3>";
echo "<h3>Atmósfera afectada: $afectada km²</h3>";

function calcularRecaudacion($mapaAfectado) {
    global $capraMajoris;
    $totalAtmosferaOriginal = contarAtmosferaPresente($capraMajoris);
    $afectadaAtmosfera = contarAtmosferaAfectada($mapaAfectado);
    if ($totalAtmosferaOriginal == 0) {
        return 0;
    }
    $totalKg = 1000000;
    $kgLiberados = ($afectadaAtmosfera / $totalAtmosferaOriginal) * $totalKg;
    $recaudacion = $kgLiberados * 7;
    return $recaudacion;
}

$recaudacion = calcularRecaudacion($mapaAvanzado);
$diferencia =$dano-$recaudacion;
echo "<hr><h3>Recaudación total: €" . round($recaudacion, 0) . "</h3>";
echo "<h3>Daños netos estimados: €" . round($diferencia, 0) . "</h3>";
?>

   
