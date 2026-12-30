<!doctype html>
<html lang="lt">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Nausodė – poilsio parkas šventėms Panevėžyje</title>
<meta name="description" content="Privati erdvė šventėms prie vandens Panevėžyje. Atraskite parką, apžiūrėkite salę ir rezervuokite renginio datą telefonu.">
<link rel="stylesheet" href="./assets/css/site.css?v=gallery1">
<script defer src="./assets/js/site.js?v=phone1"></script>
<script defer src="./assets/js/water.js"></script>
</head>
<body>
<main>
<section class="journey" id="pradzia">
<header><?php brand() ?>
<nav id="menu"><?php foreach($nav as $id=>$item): ?><a href="#<?=$id?>"><?=$item?></a><?php if($id==='galerija'): ?><a href="./istorijos/">Istorijos</a><?php endif; endforeach ?></nav>
<a href="#rezervuoti" class="pill reserve">Rezervuoti <?php icon('up') ?></a>
<button aria-label="Meniu" aria-expanded="false" aria-controls="menu" id="toggle"><?php icon('menu') ?></button>
</header>
<div class="stage">
<div class="landscape">
<img class="scene" src="./assets/images/21.webp" fetchpriority="high" alt="<?= $photos[21] ?>">
<canvas aria-hidden="true"></canvas>
<?php foreach(array_slice($scenes,1) as $group): ?>
<div class="frames" hidden>
<?php foreach($group as $id): ?><img loading="lazy" src="./assets/images/<?=$id?>.webp" alt="<?=$photos[$id]?>"><?php endforeach ?>
</div>
<?php endforeach ?>
</div>
<div class="intro">
<div class="kicker">Poilsio parkas</div>
<h1 aria-label="Nausodė"><?php foreach(mb_str_split('Nausodė') as $i=>$c): ?><span aria-hidden="true" style="--i:<?=$i?>"><?=$c?></span><?php endforeach ?></h1>
<p>Šventės ir poilsis prie vandens</p>
</div>
<div class="dock">
<button class="film"><span class="reel"><?php icon('play') ?></span><span>Žiūrėti filmą<small>00:14</small></span></button>
<a class="explore" href="#parkas">Tyrinėti <span><?php icon('arrow') ?></span></a>
<div class="slides">
<button class="circle prev" aria-label="Ankstesnė nuotrauka"><?php icon('arrow') ?></button>
<span id="number" aria-live="polite">01</span><span class="line"></span>04
<button class="circle next" aria-label="Kita nuotrauka"><?php icon('arrow') ?></button>
</div>
</div>
<div class="story">
<div class="eyebrow"><?php icon('pin') ?> Panevėžys</div>
<h2>Laikas <em>kartu</em></h2>
<p>Nuo šventinio stalo iki vandens – vos keli žingsniai. Vakarieniaukite salėje su vaizdu į parką, o sutemus pasivaikščiokite apšviestu taku. Iš Panevėžio centro patogu atvykti su „Bolt“ arba taksi.</p>
<a class="link" href="#erdves">Pažinti erdves <?php icon('arrow') ?></a>
</div>
</div>
<div id="parkas"></div>
</section>
<section id="erdves" class="dark">
<div class="panels">
<?php $n=0; foreach(['day-14.6'=>['Ant liepto','Pasitikite svečius prie vandens.'],12=>['Prie stalo','Vakarienė su vaizdu į pakrantę.'],23=>['Sutemus','Pasekite šviesomis palei tvenkinį.']] as $id=>[$title,$copy]): ?>
<article style="--i:<?=$n?>"><img loading="lazy" src="./assets/images/<?=$id?>.webp" alt="<?=$photos[$id]?>">
<div><div class="eyebrow">Erdvės &nbsp; / &nbsp; 0<?=++$n?></div><h2><?=$title?></h2><p><?=$copy?></p></div></article>
<?php endforeach ?>
</div></section>
<section id="galerija" class="wrap"><div class="eyebrow">Galerija</div><h2>Parko <em>akimirkos</em></h2>
<div class="grid"><?php foreach($galleryIds as $id): ?><button><img loading="lazy" src="./assets/images/<?=$id?>.webp" alt="<?=$photos[$id]?>"></button><?php endforeach ?></div></section>
<section class="wrap highlights" id="istorijos" aria-labelledby="stories-title">
<h2 id="stories-title">Švenčių <em>istorijos</em></h2>
<div class="highlights-list">
<?php foreach($featuredStories as [$slug,$type,$title,,,, $images]):
    $cover = array_key_first($images);
?>
<a href="./istorijos/#<?=$slug?>">
<img loading="lazy" src="./<?=storyImage($cover)?>" alt="<?=$images[$cover]?>">
<span class="eyebrow"><?=$type?></span>
<h3><?=$title?> <?php icon('up') ?></h3>
</a>
<?php endforeach ?>
</div>
<div class="story-actions">
<a class="pill" href="./istorijos/">Visos švenčių istorijos <?php icon('arrow') ?></a>
<a class="link" href="<?=$facebookUrl?>" target="_blank" rel="noopener noreferrer">Nausodė „Facebook“ <?php icon('up') ?></a>
</div>
</section>
<section class="booking dark wrap" id="rezervuoti"><div class="eyebrow">Rezervacija tik telefonu</div>
<h2>Kada <em>susitinkame?</em></h2>
<p>Paskambinkite – patikrinsime, ar jūsų pasirinkta data laisva, ir aptarsime šventės detales.</p>
<a class="pill" href="<?=$phoneHref?>"><?php icon('phone') ?> Skambinti <?=$phone?></a>
</section>
<section class="wrap split" id="duk"><div><div class="eyebrow">DUK</div><h2>Prieš <em>šventę</em></h2></div>
<div><?php foreach($faq as $q=>$a): ?><details><summary><?=$q?></summary><p><?=$a?></p></details><?php endforeach ?></div></section>
</main>
<footer class="dark" id="kontaktai"><div class="wrap">
<div class="eyebrow">Kontaktai</div><h2>Susisiekime</h2>
<div class="contacts"><a href="<?=$phoneHref?>"><?=$phone?></a><a href="mailto:nausodesparkas@gmail.com">nausodesparkas@gmail.com</a>
<a href="<?=$facebookUrl?>" target="_blank" rel="noopener noreferrer">Facebook <?php icon('up') ?></a>
<a href="https://www.google.com/maps/dir/?api=1&amp;destination=<?=$coordinates?>" target="_blank" rel="noopener">Trakų g. 21, Nausodė <?php icon('up') ?></a></div>
<iframe class="map" title="Poilsio parkas Nausodė, Trakų g. 21" loading="lazy" src="https://www.openstreetmap.org/export/embed.html?bbox=24.24744,55.72168,24.27944,55.73168&amp;layer=mapnik&amp;marker=<?=$coordinates?>"></iframe>
<?php brand() ?></div></footer>
<dialog id="media" class="gallery-viewer" aria-label="Medijos peržiūra"><button class="close circle" aria-label="Uždaryti"><?php icon('close') ?></button>
<video controls muted playsinline preload="none" src="./assets/video/lieptas.mp4"></video>
<img alt=""><button class="circle prev" aria-label="Ankstesnė"><?php icon('arrow') ?></button><button class="circle next" aria-label="Kita"><?php icon('arrow') ?></button></dialog>
</body></html>
