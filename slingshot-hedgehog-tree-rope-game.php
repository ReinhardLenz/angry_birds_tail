

  <?php include('../templates/header.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/p5@1.9.0/lib/p5.min.js"></script>
    
<!--    <script src="https://cdn.jsdelivr.net/npm/p5@1.4.1/lib/addons/p5.sound.min.js"></script> -->
    <script src="https://unpkg.com/matter-js@0.19.0/build/matter.min.js"></script>
    <meta charset="utf-8" />

    <!-- English -->
<title lang="en">Hedgehog Slingshot Game & Real-Life Rope Saw Solution</title>
<meta name="description" lang="en" content="A fun JavaScript Angry Birds-style game using a hedgehog and tail to hit beer glasses, inspired by solving a real-life tree-cutting problem with a rope saw.">
<meta name="keywords" lang="en" content="slingshot game, angry birds clone, hedgehog game, javascript game, rope saw, tree cutting, cottage safety, creative problem solving, DIY tools, beer glass game">

<!-- Finnish -->
<title lang="fi">Siililinko-peli ja köysisahan käyttö puunkaadossa</title>
<meta name="description" lang="fi" content="JavaScript-peli siilillä ja hännällä, jossa osutaan olutlaseihin – innoituksena oikean puun kaato köysisahalla mökillä.">
<meta name="keywords" lang="fi" content="linkopeli, siilipeli, köysisaha, puunkaato, mökkiturvallisuus, tee-se-itse, javascript-peli, olutlasi, ongelmanratkaisu, Angry Birds-tyyli">

<!-- French -->
<title lang="fr">Jeu de Fronde avec un Hérisson & Scie à Corde Réelle</title>
<meta name="description" lang="fr" content="Jeu JavaScript inspiré d’Angry Birds où un hérisson frappe des verres de bière – inspiré d’un vrai problème de coupe d’arbre avec une scie à corde.">
<meta name="keywords" lang="fr" content="jeu de fronde, jeu hérisson, scie à corde, couper un arbre, sécurité chalet, jeu javascript, clone Angry Birds, résolution créative, bricolage, verres de bière">

<!-- Russian -->
<title lang="ru">Рогатка с ёжиком и пила на верёвке — игра и решение</title>
<meta name="description" lang="ru" content="JavaScript-игра в стиле Angry Birds с ёжиком, вдохновлённая реальной задачей спиливания дерева с помощью верёвочной пилы у дачи.">
<meta name="keywords" lang="ru" content="рогатка, ёжик, javascript-игра, пила на верёвке, удаление дерева, безопасность дачи, Angry Birds, креативное решение, пиво, игра с хвостом">



    <script src="slingshot.js"></script>
    <script src="bird.js"></script>
    <script src="box.js"></script>
    <script src="ground.js"></script>
    <script src="sketch.js"></script>
    <script src="vertix.js"></script>

    <?php
// choose visitor language, e.g. en | fi | fr | ru


define('SITE_ROOT', dirname(__DIR__));          // /home/users/.../raikkulenz.kapsi.fi
define('I18N_PATH', SITE_ROOT . '/language_json/');

$strings = json_decode(
    file_get_contents(I18N_PATH . 'languages_saha.json'),
    true
);

function t1(string $id): string
{
    global $strings, $lang;
    return htmlspecialchars($strings[$lang][$id] ?? '', ENT_QUOTES, 'UTF-8');
}

?>




<br>
<br>
<br>
<br>

<br>





<h1><?= t1('SA1') ?></h1>



<br>
<div id="tryckknapp"></div>

    <div id="mycanvas"></div>
    <br>
    



    <br>
<?= t1('SA20') ?><br> 
<br>
<p>
<?= t1('SA2') ?><br> 
</p>
<br>
<img src="../sahakuvat/saha1.png" width="300" height="375">

<p>
<?= t1('SA3') ?><br> 
</p>
<br>
<img src="../sahakuvat/saha10.png" width="300" height="116">

<p>
<?= t1('SA4') ?><br> 
</p>
<br>
<img src="../sahakuvat/saha8.png" >

<p>
<?= t1('SA5') ?><br> 
</p>
<br>

<p>
<?= t1('SA6') ?><br> 
</p>
<br>

<p>
<?= t1('SA7') ?><br> 
</p>
<br>
<img src="../sahakuvat/saha3.png" width="300" height="234">

<p>
<?= t1('SA8') ?><br> 
</p>
<br>

<img src="../sahakuvat/saha4.png" width="300" height="277">
<p>
<?= t1('SA9') ?><br> 
</p>
<br>

<p>
<?= t1('SA10') ?><br> 
</p>
<br>

<p>
<?= t1('SA11') ?><br> 
</p>
<br>

<p>
<?= t1('SA12') ?><br> 
</p>
<br>
<img src="../sahakuvat/saha6.png" width="300" height="401">

<p>
<?= t1('SA13') ?><br> 
</p>
<br>
<img src="../sahakuvat/saha5.png" width="300" height="322">

<p>
<?= t1('SA14') ?><br> 
</p>
<br>
<img src="../sahakuvat/saha9.png" width="300" height="400">

<p>
<?= t1('SA15') ?><br> 
</p>
<br>
<img src="../sahakuvat/saha7.png" width="300" height="400">

<p>
<?= t1('SA16') ?><br> 
</p>
<br>
<img src="../sahakuvat/saha2.png" width="300" height="264">
<p>
<?= t1('SA17') ?><br> 
</p>
<br>

<p>
<?= t1('SA18') ?><br> 
</p>
<br>

<p>
<?= t1('SA19') ?><br> 
</p>
<br>



<br>

<p>
<?= t1('SA21') ?><br> 
</p>
<br>


<iframe width="560" height="315" src="https://www.youtube.com/embed/M1qgjf1r4ZU?controls=0" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
    




<br>

<!-- 
<script src="saha/slingshot_sketch.js"></script>
    <script src="saha/box.js"></script>
    <script src="saha/bird.js"></script>
    <script src="saha/ground.js"></script>
    <script src="saha/slingshot.js"></script>

-->


<?php include('../templates/footer.php'); ?>



</body>
</html>
