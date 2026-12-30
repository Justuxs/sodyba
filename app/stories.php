<?php
declare(strict_types=1);

$facebookUrl = 'https://www.facebook.com/p/Poilsio-parkas-Nausodė-100083318531778/';

function storyImage(int|string $key): string
{
    return 'assets/images/'.(in_array($key, [12, 16], true) ? '' : 'stories/').$key.'.webp';
}

// Publication dates are not necessarily the dates of the celebrations.
$stories = [
    ['saksofonas','Muzika','Saksofonas ant liepto','2025-07-12',
     'Medinis lieptas šįkart tapo scena. Ant liepto tilpo muzikantas, saksofonas ir viena kolonėlė. Už nugaros – žalias krantas, o po kojomis vandenyje plaukė debesys.',
     'reel/509394835564839',['509-1'=>'Saksofonininkas ant liepto','509-0'=>'Muzikantas prie tvenkinio']],
    ['kaledos','Teminiai vakarai','Raudonos Kalėdos','2024-12-14',
     'Prie lango sužibo eglutė. Tą gruodžio vakarą raudona šviesa užliejo ir mūro kolonas, ir lubas, o tarp eglutės ir langų savo vietą rado didžėjaus pultas.',
     'reel/1273747637301696',['127-0'=>'Apšviesta eglutė prie lango','127-1'=>'Raudonai apšviesta salė']],
    ['helovinas','Teminiai vakarai','Helovino svečiai','2024-10-26',
     'Sutemus prie tvenkinio pasirodė pirmieji kaukėti svečiai. Salėje jų jau laukė sidabrinių juostelių siena. Prie jos bendrai nuotraukai susirinko visa persirengėlių kompanija – nuo Džokerio iki svečių su kaukolės kaukėmis.',
     'photo.php?fbid=536377475816199',['p5'=>'Kostiumuota Helovino kompanija','p2'=>'Kaukėti svečiai prie vandens','p4'=>'Helovino kostiumai prie sidabrinės užuolaidos']],
    ['staigmena','Jubiliejai','Draugų paslaptis','2024-09-27',
     'Jubiliatui staigmeną suruošė draugai. Kol laukė vakaro kaltininko, ant ilgo stalo išrikiavo gėles, o salės gale įrengė kampelį nuotraukoms su juodais ir auksiniais balionais.',
     'reel/1213753486399137',['121-0'=>'Jubiliejui paruoštas stalas','121-1'=>'Balionai prie žvilgančios sienelės']],
    ['rugpjutis','Dekoras','Auksinis pasitikimas','2024-08-02',
     'Rugpjūčio saulė dar aukštai, o iš kiemo į salę jau veda juodų ir auksinių balionų arka. Nuo durų atsiveria vaizdas į lieptą ir vingiuojantį pakrantės taką.',
     'photo.php?fbid=477217465065534',['p8'=>'Juodi ir auksiniai balionai prie durų','p7'=>'Takelis tarp salės ir tvenkinio']],
    ['obuoliai','Dekoras','Ramunės ir obuoliai','2024-07-13',
     'Ant pilkos staltiesės tarp baltų ramunių išsirikiavo žali obuoliai. Vienos gėlės kilo aukštai virš taurių, kitos vos kyšojo iš mažų vazelių. Pro atviras duris matėsi vasaros žaluma.',
     'photo.php?fbid=464979296289351',['12'=>'Žali obuoliai ir ramunės ant stalo','p13'=>'Vasaros stalo gėlės','p11'=>'Saulėta parko veja']],
    ['veidrodis','Teminiai vakarai','Veidrodis vakarėlyje','2024-03-02',
     'Šventės nuotraukoms šįkart užteko atsistoti priešais veidrodį. Veidrodžio rėmas švietė žaliai, o kitoje salės pusėje prie langų jau laukė muzikos pultas.',
     'photo.php?fbid=385223744264907',['p14'=>'Šviečiantis nuotraukų veidrodis','16'=>'Šventės stalas ir muzikos pultas']],
    ['sidabras','Dekoras','Sidabrinis gruodis','2023-12-16',
     'Sidabriniai balionai ir ilgos blizgios juostelės atspindėjo vis kitas salės spalvas. Nuo stalo buvo matyti už langų sutemęs parkas, o prie plytų sienos žibėjo vakaro fotografijų kampelis.',
     'photo.php?fbid=339568638830418',['p19'=>'Sidabrinė fotografijų sienelė','p20'=>'Mėlynai apšviestas stalas','p17'=>'Šventės šviesos prie plytų sienos']],
    ['keturiasdesimt','Jubiliejai','Keturiasdešimt!','',
     'Nuo ramaus vakarinio parko vaizdo iki spalvotomis šviesomis užlietos salės. Į trumpą keturiasdešimtmečio filmuką svečiai sudėjo ir bendras nuotraukas, ir šokių aikštelės akimirkas.',
     'reel/598551629684523',['598-0'=>'Keturiasdešimtmečio vaizdo įrašo pradžia','598-1'=>'Jubiliejaus akimirkų koliažas']],
    ['pavasaris','Dekoras','Geltona pavasario nata','',
     'Ilgas stalas nusidriekė palei langus. Prie kiekvienos lėkštės – ryškiai geltona servetėlė. Vakarėjant spalvotos šviesos nudažė staltieses iš pradžių mėlynai, paskui žaliai.',
     'reel/957014369371782',['957-0'=>'Geltonos servetėlės ant šventinio stalo','957-1'=>'Spalvotomis šviesomis apšviestas stalas']],
    ['mamai','Jubiliejai','Daina mamai','',
     'Mamos jubiliejaus proga šeima paruošė muzikinę staigmeną. Prie pat svečių stalo dainavo Liudas Mikalauskas, o jam akompanavo pianistė Beata.',
     'reel/258384926660226',['258-0'=>'Liudo Mikalausko pasirodymas salėje','258-1'=>'Muzikinė dovana mamai']],
    ['egle','Muzika','Viešnia šokių aikštelėje','',
     'Šį vakarą svečius nustebino Eglė Jakštytė. Įraše kamera sukasi kartu su šokančiais svečiais, todėl pasirodymą matome iš paties šokių aikštelės vidurio.',
     'reel/612762430411719',['612-0'=>'Vakaro svečiai šokių aikštelėje','612-1'=>'Pasirodymas salėje']],
    ['meskis','Teminiai vakarai','Į svečius užsuko Meškis','2022-10-15',
     'Vieną spalio vakarą prie apšviestos salės durų pasirodė didžiulis baltas Meškis. Tamsiame kieme jo buvo tiesiog neįmanoma nepastebėti.',
     'photo.php?fbid=137222359065048',['p25'=>'Baltas Meškis vakare prie salės']],
];
