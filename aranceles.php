<?php
require_once 'mascotas.php';

function aplicarRecargoPorEspecie(array $servicios, string $especie){


$multiplicador= match ($especie) {
    "perro"=> 1.0 ,
    "gato"=>1.1 ,
    "conejo"=>1.2,
    "hamster"=>1.2,
    "reptil"=>1.35,
    "ave"=>1.35,
    "otro"=>1.15,
};
    return array_map(
        fn($precio)=> (int) round($precio * $multiplicador),
        $servicios
    );
};

function aplicarDescuentoPorEdad(array $servicios, int $edad){


$descuento = 0;
 if($edad < 1 ){
    $descuento= 15;
}elseif($edad >= 1 and $edad <= 8    ){
    $descuento = 0;
}elseif($edad > 8){
    $descuento = 10;
}
return array_map(
        fn($precio) => (int) round($precio * (1 - $descuento / 100)),   
        $servicios
    );

    
};




   

    
$servicios = [
    "consulta" => 3500,
    "vacuna" => 5000,
    "cirugia" => 25000,
    "internacion" => 8000, 
    "peluqueria" => 4000,
];



$servicios_con_recargo = aplicarRecargoPorEspecie($servicios, $especie);


$servicios_finales = aplicarDescuentoPorEdad($servicios_con_recargo, $edad);

//DESAFIO MUEJEJJEEJEJ
// $precio_dia = 8000; // precio base de internación
// echo "<pre>🏥 Internación: $$precio_dia/día\n\n";

// for ($i = 1; $i <= 7; $i++) {
//     echo "$i día(s): $" . ($precio_dia * $i) . "\n";
// }
// echo "</pre>";

//validacion👀
// // Aplicar recargo y descuento
// $servicios_con_recargo = aplicarRecargoPorEspecie($servicios, $especie);
// $servicios_finales = aplicarDescuentoPorEdad($servicios_con_recargo, $edad);

// // FOREACH SIMPLE
// echo "<pre>";
// echo "tabla de precios para $nombre";
// echo "<pre>";
// foreach ($servicios_finales as $servicio => $precio) {
//     echo "$servicio: $$precio\n";

// }
// echo "</pre>";
