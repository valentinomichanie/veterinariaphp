<?php   

$nombre = "Owen"; // nombre de la mascota
$especie = "perro"; // perro, gato, conejo, etc.
$edad = 0.5; // años
$peso = 31; // kg
$vacunado = true; // true o false
$duenio = "Michanie valentino"; // nombre del dueño
$ultima_visita = "2026-01-15";

//desafio extra prime nashe😎


$visita =strtotime($ultima_visita);
$hoy =time( );
$dias =floor(($hoy-$visita )/86400);


//validacion
// echo("----------FICHA DE MASCOTA--------------");
// echo "<pre>" ;
// echo("paciente: $nombre\n");
// echo("dueño: $duenio\n");
// echo("edad $edad\n");
// echo("peso $peso\n");
// if ($vacunado==true)  {
//     echo("vacunado: si\n");          
// }
// else{
//     echo ("vacunado: no\n");
// }
// echo("ultima visita: hace $dias dìas\n");


// echo "</pre>" ;


