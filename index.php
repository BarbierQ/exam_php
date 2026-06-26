<?php include __DIR__ . "/header.php"; ?>

    <title>Cocktail corp</title>

<div class="container">
    <!--    lien demandé avant qu'il soit ajouté à la navbar-->
    <!--    <a href="/list.php">Vos Cocktails</a>-->
    <h1>Recherche des Cocktails</h1>
    <form action="search.php" method="post">
        <input type="text" class="form-control" name="cocktailName" placeholder ="Rechercher un Cocktail">
        <button type="submit">Rechercher</button>
    </form>
</div>

<?php include __DIR__ . "/footer.php"; ?>