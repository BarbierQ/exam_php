<?php
include __DIR__ . "/header.php";

$cocktailName = $_POST["cocktailName"];

$cocktails = json_decode(file_get_contents("https://www.thecocktaildb.com/api/json/v1/1/search.php?s=$cocktailName"),true);

//var_dump($cocktails);


if($cocktails["drinks"] == null){
    echo "Aucune boisson n'a été trouvée<br>";
}elseif($cocktails["drinks"] == 'no data found'){
    echo "Veuillez entrer le nom d'une boisson<br>";
}

//foreach($cocktails["drinks"] as $drink){
//    var_dump($drink);
//}

?>
<title>Recherche de Cocktails</title>
<!--lien demandé avant qu'il soit ajouté à la navbar-->
<!--<a href="index.php">Revenir à la recherche</a>-->
<div class="container">
    <div class="row row-gap-4">
        <?php foreach ($cocktails["drinks"] as $drink) : ?>
        <div class="col-md-4 d-flex align-items-stretch">
            <div class="card card-body">
                <h5 class="card-title"><?= $drink["strDrink"]?></h5>
                <img src="<?=$drink['strDrinkThumb']?>" alt="image de la boisson" class="card-image">
                <p class="card-text">Ingrédients:</p>
            <ul>
                <?php for ($i = 1; $i < 16; $i++) : ?>
                <?php if ($drink["strIngredient$i"] != null): ?>
                <li><?=$drink["strIngredient$i"]?></li>
                <?php else: ?>
                <?php $i=16;?>
                <?php endif?>
                <?php endfor; ?>
            </ul>
                <p>Instructions:
                    <?php if($drink["strInstructionsFR"] != ''):?>
                        <?=$drink["strInstructionsFR"]?>
                    <?php else:?>
                    Aucune instruction n'est fournie pour cette boisson en français
                    <?php endif?>
                </p>
                <a href="add.php?id=<?=$drink['idDrink'] ?>">Ajouter <?= $drink["strDrink"]?></a>
            </div>
        </div>
        <?php endforeach?>
    </div>
</div>
<?php include __DIR__ . "/footer.php";?>
