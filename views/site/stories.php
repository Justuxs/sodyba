<!doctype html>
<html lang="lt">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Švenčių istorijos | Nausodė</title>
<meta name="description" content="Švenčių nuotraukos ir pasakojimai iš poilsio parko „Nausodė“. Muzika ant liepto, jubiliejai ir teminiai vakarai.">
<link rel="stylesheet" href="../assets/css/site.css">
<link rel="stylesheet" href="../assets/css/stories.css">
<script defer src="../assets/js/stories.js"></script>
</head>
<body id="top">
<header><a href="../" class="back"><?php icon('arrow') ?> Į pradžią</a>
<a class="brand" href="../">Nausodė</a>
<a class="reserve pill" href="../#rezervuoti">Rezervuoti <?php icon('up') ?></a></header>
<main>
<div class="cover"><h1>Švenčių <em>istorijos</em></h1></div>
<div class="filters" aria-label="Rodyti istorijas" role="group">
<?php foreach(['Visos','Jubiliejai','Muzika','Teminiai vakarai','Dekoras'] as $i=>$type): ?>
<button aria-pressed="<?=$i?'false':'true'?>"><?=$type?></button>
<?php endforeach ?></div>
<div id="entries">
<?php foreach($stories as $index=>[$slug,$type,$title,$date,$description,$source,$images]): ?>
<article id="<?=$slug?>" data-type="<?=$type?>">
<div class="copy">
<div class="eyebrow"><?=$type?><?php if($date): ?><time datetime="<?=$date?>">Įkelta <?=$date?></time><?php endif ?></div>
<h2><?=$title?></h2>
<p><?=$description?></p>
<a class="link" href="https://www.facebook.com/<?=$source?>" target="_blank" rel="noopener noreferrer">Įrašas „Facebook“ <?php icon('up') ?></a>
</div>
<div class="prints">
<?php foreach($images as $key=>$alt): ?>
<button aria-label="Išdidinti – <?=$alt?>"><img loading="<?=$index?'lazy':'eager'?>" src="../<?=storyImage($key)?>" alt="<?=$alt?>"></button>
<?php endforeach ?>
</div>
</article>
<?php endforeach ?>
</div>
</main>
<footer class="dark"><a href="#top">Į viršų ↑</a><a href="<?=$facebookUrl?>" target="_blank" rel="noopener noreferrer">Facebook <?php icon('up') ?></a><a href="../#kontaktai">Kontaktai <?php icon('up') ?></a></footer>
<dialog id="media" aria-label="Šventės nuotraukos">
<button class="circle close" aria-label="Uždaryti"><?php icon('close') ?></button>
<img alt=""><button class="circle prev" aria-label="Ankstesnė"><?php icon('arrow') ?></button>
<button class="circle next" aria-label="Kita"><?php icon('arrow') ?></button>
<output></output>
</dialog>
</body></html>
