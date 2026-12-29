<!doctype html>
<?php require_once(__DIR__ . '/header.php');?>
    <main>
        <div id="liste-oeuvres">
            <?php foreach($oeuvres as $compteur => $oeuvre) { ?>
            <article class="oeuvre">
                <a href="oeuvre.php?idoeuvre=<?=$compteur;?>">
                    <img src="<?=$oeuvre['image']?>" alt="Dodomu">
                    <h2><?php echo $oeuvre['title']; ?></h2>
                    <p class="description"><?=$oeuvre['author']?></p>
                </a>
            </article>
            <?php } ?>
        </div>
        <?php require_once(__DIR__ . '/footer.php');?>
    </main>