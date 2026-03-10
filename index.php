<?php

//ARRAY INDEXADO
$dados = ['Ono', 'Dsm', '1º ciclo', 'vespertino', 'superior', 'FATEC', 'PG'];

foreach($dados as $d){
   echo "<Br>" . $d; 
}

// $elementos = count($dados); // serve como um for para percorrer o vetor/array
// echo "<Br>" . $elementos;

// for($i=0; $i<$elementos; $i++){
//     echo "<br>" . $dados[$i];
// }//

//ARRAY ASSOCIATIVO
$notas = [
    'p1' => 8,
    'p2' => 7.5,
    'trabalho' => 6
];

$soma = 0;

foreach($notas as $valor){
    echo "<br>" . $valor;
    $soma = $soma + $valor;
}

$media = $soma/3;

$notas['media'] = number_format($media, 2,',', '.');

// echo "<br>Prova: " . $notas['p1']; //escrever o registro como string usando o identificador no caso do associativo
echo "<hr>"; 

foreach($notas as $chave => $valor){
echo "<br>" . $chave . ": " . $valor;
}

echo "<hr>";

foreach($notas as $n){
    echo "<br>" . $n;
}

?>