<?php
include __DIR__ . "/pdo.php";
include __DIR__ . "/header.php";

$sql = "SELECT * FROM cocktail";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$cocktails = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($cocktails) < 1){
    echo "Votre liste de cocktail est vide";
}

//foreach ($cocktails as $cocktail) {
//    var_dump($cocktail);
//}

?>
<title>Mes Cocktails</title>
    <div class="container">
<!--        lien demandé avant qu'il soit ajouté à la navbar-->
<!--        <a href="index.php">Chercher un cocktail</a>-->
        <h1>Mes Cocktails</h1>
        <div class="row row-gap-4">
            <?php foreach ($cocktails as $cocktail) : ?>
            <div class="col-md-4 d-flex align-items-stretch">
                <div class="card card-body">
                    <h5 class="card-title"><?=$cocktail['name'];?></h5>
                    <img src="<?=$cocktail['imgsource']?>" alt="image de la boisson" class="card-image">
                    <p class="card-text">Instructions: <br>
                        <?php if($cocktail['instruction'] != ''):?>
                            <?= $cocktail['instruction']; ?></p>
                        <?php else:?>
                            <?= "Aucune instruction n'est disponible" ?>
                        <?php endif?>
                </div>
            </div>
            <?php endforeach ?>
       </div>
    </div>

<?php include __DIR__ . "/footer.php"; ?>