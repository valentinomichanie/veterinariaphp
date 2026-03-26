<?php
require_once 'mascotas.php'; 
require_once 'aranceles.php';
require_once 'turno.html';
require_once 'funciones.php';

//  Verificar  POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: turno.html');
    exit;
}

//  Recibir y sanitizar campos
$nombre_mascota = htmlspecialchars(trim($_POST['nombre_mascota'] ?? ''));
$especie = htmlspecialchars(trim($_POST['especie'] ?? ''));
$edad = (int) trim($_POST['edad'] ?? '');
$peso = (float) trim($_POST['peso'] ?? '');
$duenio = htmlspecialchars(trim($_POST['duenio'] ?? ''));
$email = htmlspecialchars(trim($_POST['email'] ?? ''));
$servicio = htmlspecialchars(trim($_POST['servicio'] ?? ''));
$mensaje = htmlspecialchars(trim($_POST['mensaje'] ?? ''));

//  Validar
$errores = [];

if (empty($nombre_mascota)) $errores[] = "El nombre de la mascota es obligatorio";
if (empty($especie)) $errores[] = "La especie es obligatoria";
if (empty($duenio)) $errores[] = "El nombre del dueño es obligatorio";
if (empty($email)) $errores[] = "El email es obligatorio";
if (empty($servicio)) $errores[] = "El servicio es obligatorio";

if (!is_numeric($edad) || $edad < 0 || $edad > 30) {
    $errores[] = "La edad debe estar entre 0 y 30 años";
}

if (!is_numeric($peso) || $peso <= 0) {
    $errores[] = "El peso debe ser mayor a 0";
}

if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El email no es válido";
}

$especies_validas = ['perro', 'gato', 'conejo', 'reptil', 'ave', 'otro'];
if (!in_array($especie, $especies_validas)) {
    $errores[] = "Especie no válida";
}

$servicios_disponibles = ['consulta', 'vacuna', 'cirugia', 'internacion', 'peluqueria'];
if (!in_array($servicio, $servicios_disponibles)) {
    $errores[] = "Servicio no válido";
}

//  Si hay errores, mostrar
if (!empty($errores)) {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <title>Errores</title>
        <style>
            body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
            .error { color: red; background: #ffe6e6; padding: 15px; border-radius: 5px; }
            a { color: #667eea; }
        </style>
    </head>
    <body>
        <h1> Errores</h1>
        <div class='error'><ul>";
    foreach ($errores as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul></div>
        <p><a href='turno.html'>← Volver y corregir</a></p>
    </body>
    </html>";
    exit;
}

//  TODO BIEN 
$servicios = [
    "consulta" => 3500,
    "vacuna" => 5000,
    "cirugia" => 25000,
    "internacion" => 8000,
    "peluqueria" => 4000,
];


$servicio_seleccionado = [$servicio => $servicios[$servicio]];

// geneerar   ficha
$ficha = generarFichaCompleta(
    $nombre_mascota,
    $especie,
    $edad,
    $peso,
    $vacunado, 
    $servicio_seleccionado
);


echo "<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <title>Turno Confirmado</title>
</head>
<body>
    <h1 style='text-align: center; color: #4CAF50;'> Turno Solicitado con Éxito</h1>
    
    <!-- FICHA GENERADA CON LA FUNCIÓN DE LA PARTE 3 -->
    $ficha
    
    <div style='max-width: 700px; margin: 20px auto; padding: 20px; background: #e3f2fd; border-radius: 10px;'>
        <h2> Datos del Turno</h2>
        <ul>
            <li><strong>Dueño:</strong> $duenio</li>
            <li><strong>Email:</strong> $email</li>
            <li><strong>Servicio:</strong> " . ucfirst($servicio) . "</li>";
if (!empty($mensaje)) {
    echo "<li><strong>Mensaje:</strong> $mensaje</li>";
}
echo "  </ul>
    </div>
    
    <p style='text-align: center;'>
        <a href='turno.html' style='color: #667eea;'>← Solicitar otro turno</a>
    </p>
</body>
</html>";
