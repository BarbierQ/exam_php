<?php
include __DIR__ . "/pdo.php";

$drink_id = $_GET['id'];

$cocktail = json_decode(file_get_contents("https://www.thecocktaildb.com/api/json/v1/1/lookup.php?i=$drink_id"), true);


$sql = "SELECT * FROM cocktail where api_id = $drink_id";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$cocktails = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$cocktails) {
    $sql = "INSERT INTO cocktail(api_id, name, instruction, imgsource) values(:api_id, :name, :instruction, :imgsource)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'api_id' => htmlspecialchars($drink_id),
        'name' => $cocktail['drinks'][0]['strDrink'],
        'instruction' => $cocktail['drinks'][0]['strInstructionsFR'],
        'imgsource' => $cocktail['drinks'][0]['strDrinkThumb']
    ]);
}

header("Location: /list.php");