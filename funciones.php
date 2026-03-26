<?php

require_once "mascotas.php";
require_once "aranceles.php";
function generarFichaCompleta(
    string $nombre,
    string $especie,
    int $edad,
    float $peso,
    bool $vacunado,
    array $servicios
): string {
    
    // 1️⃣ Reutilizar funciones existentes
    $servicios_con_recargo = aplicarRecargoPorEspecie($servicios, $especie);
    $servicios_finales = aplicarDescuentoPorEdad($servicios_con_recargo, $edad);
    
    // 2️⃣ Calcular totales
    $total_base = array_sum($servicios);
    $total_final = array_sum($servicios_finales);
    $ahorro = $total_base - $total_final;
    
    // 3️⃣ Construir HTML con layout de 2 columnas
    $html = "
    <style>
        .container {
            display: flex;
            gap: 20px;
            max-width: 900px;
            margin: 20px auto;
            font-family: Arial, sans-serif;
        }
        .ficha-principal {
            flex: 2;
            border: 2px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .tabla-lateral {
            flex: 1;
            border: 2px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .ficha-principal th, .tabla-lateral th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
        }
        .ficha-principal td {
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
        }
        .tabla-lateral td {
            padding: 8px 12px;
            border-bottom: 1px solid #eee;
        }
        .tabla-lateral tr:last-child td {
            border-bottom: none;
        }
        .tabla-servicios {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .tabla-servicios th {
            background-color: #764ba2;
            color: white;
            padding: 8px;
            text-align: left;
        }
        .tabla-servicios td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        .total-row {
            background-color: #e8f5e9;
            font-weight: bold;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 12px;
            color: white;
            background-color: #ff9800;
        }
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
        }
    </style>
    
    <div class='container'>
        <!-- FICHA PRINCIPAL -->
        <table class='ficha-principal'>
            <tr><th colspan='3'>🐾 FICHA DE MASCOTA</th></tr>
            <tr><td><strong>Nombre:</strong></td><td colspan='2'>$nombre</td></tr>
            <tr><td><strong>Especie:</strong></td><td colspan='2'>$especie <span class='badge'>+" . obtenerRecargoPorEspecie($especie) . "%</span></td></tr>
            <tr><td><strong>Edad:</strong></td><td colspan='2'>$edad años</td></tr>
            <tr><td><strong>Peso:</strong></td><td colspan='2'>$peso kg</td></tr>
            <tr><td><strong>Vacunado:</strong></td><td colspan='2'>" . ($vacunado ? "✅ Sí" : "❌ No") . "</td></tr>
            
            <tr><th colspan='3'>💰 SERVICIOS</th></tr>
            <tr>
                <th>Servicio</th>
                <th>Precio Base</th>
                <th>Precio Final</th>
            </tr>
    ";
    
    // 4️⃣ Foreach para mostrar servicios
    foreach ($servicios as $servicio => $precio_base) {
        $precio_final = $servicios_finales[$servicio];
        $html .= "
        <tr>
            <td>" . ucfirst($servicio) . "</td>
            <td>$" . number_format($precio_base, 0, ',', '.') . "</td>
            <td>$" . number_format($precio_final, 0, ',', '.') . "</td>
        </tr>
        ";
    }
    
    // 5️⃣ Totales
    $html .= "
            <tr class='total-row'>
                <td>TOTAL</td>
                <td>$" . number_format($total_base, 0, ',', '.') . "</td>
                <td>$" . number_format($total_final, 0, ',', '.') . "</td>
            </tr>
    ";
    
    if ($ahorro > 0) {
        $html .= "<tr><td colspan='3' style='text-align:center; background-color: #e8f5e9; color:#4CAF50;'><strong>💵 Ahorraste: $" . number_format($ahorro, 0, ',', '.') . "</strong></td></tr>";
    }
    
    $html .= "
        </table>
        
        <!-- TABLA LATERAL: RECARGOS POR ESPECIE -->
        <table class='tabla-lateral'>
            <tr><th> RECARGO POR ESPECIE</th></tr>
            <tr><td><strong>🐕 Perro</strong></td><td style='text-align: right;'>0%</td></tr>
            <tr><td><strong>🐈 Gato</strong></td><td style='text-align: right;'>+10%</td></tr>
            <tr><td><strong>🐰 Conejo</strong></td><td style='text-align: right;'>+20%</td></tr>
            <tr><td><strong>🐹 Hámster</strong></td><td style='text-align: right;'>+20%</td></tr>
            <tr><td><strong>🦎 Reptil</strong></td><td style='text-align: right;'>+35%</td></tr>
            <tr><td><strong>🦜 Ave</strong></td><td style='text-align: right;'>+35%</td></tr>
            <tr><td><strong> Otro</strong></td><td style='text-align: right;'>+15%</td></tr>
            <tr style='background-color: #fff3cd;'><td colspan='2' style='text-align: center;'><em>Recargo aplicado a esta ficha:<br><strong style='color: #ff9800; font-size: 18px;'>" . obtenerRecargoPorEspecie($especie) . "%</strong></em></td></tr>
        </table>
    </div>
    ";
    
    return trim($html);
}

// Función auxiliar para obtener el porcentaje de recargo
function obtenerRecargoPorEspecie(string $especie): int {
    return match ($especie) {
        'perro' => 0,
        'gato' => 10,
        'conejo' => 20,
        'hamster' => 20,
        'reptil' => 35,
        'ave' => 35,
        default => 15
    };
}



