<?php
// Atv 1
echo "Hello world! <br>";

// Atv 2 
$nome = "Lucas";
$idade = 18;

// Atv 3 
$n1 = 10;
$n2 = 1;

echo $n1 + $n2 . "<br>";
echo $n1 - $n2 . "<br>";
echo $n1 * $n2 . "<br>";
echo $n1 / $n2 . "<br>";

// Atv 4
$n3 = 10;
$n4 = 2;

if ($n3 % $n4 == 0){
	echo "O número é par! <br>";
}

// Atv 5
$maiorIdade = 18;
$idade1 = 15;

if ($idade1 >= $maiorIdade){
	echo "Você é de maior <br>";
} else {
	echo "Você é de menor <br>";
}

// Atv 6
for($i = 0; $i <= 10; $i++){
	echo "Este é o número: " . $i . " <br>";
}

// Atv 7
$frutas = ["maçã", "banana", "uva"];

foreach ($frutas as $fruta) {
	echo $fruta . "<br>";
}

// Atv 8
echo "Seja bem vindo " . $nome . "! <br>";

// Atv 9

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome']; 
    echo "O nome recebido é: " . htmlspecialchars($nome); 
}

// Atv 10
$j = 1;

while($j <= 5){
	echo $j . "<br>";
	$j++;
}


<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Formulário de Nome</title>
</head>
<body>

  <h2>Digite seu nome</h2>

  <form action="#" method="post">
    <label for="nome">Nome:</label><br><br>
    <input type="text" id="nome" name="nome" placeholder="Seu nome aqui" required>
    <br><br>
    <button type="submit">Enviar</button>
  </form>

</body>
</html>