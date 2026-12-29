<!doctype html>
<?php require_once(__DIR__ . '/header.php'); ?>
<main>
    <?php $idoeuvre=$_GET['idoeuvre'];
    if($idoeuvre >= 0 && $idoeuvre < count($oeuvres)) {?>
    <article id="detail-oeuvre">
        <div id="img-oeuvre">
            <img src="<?=$oeuvres[$idoeuvre]['image'];?>">
        </div>
        <div id="contenu-oeuvre">
            <h1><?=$oeuvres[$idoeuvre]['title'];?></h1>
            <p class="description"><?=$oeuvres[$idoeuvre]['author'];?></p>
            <p class="description-complete">
                <?=$oeuvres[$idoeuvre]['description'];?>
            </p>
        </div>
    </article>
    <?php } else echo "Il n'existe aucune oeuvre à ce numéro."?>
</main>
<?php require_once(__DIR__ . '/footer.php'); ?>