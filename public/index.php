<?php
declare(strict_types=1);
date_default_timezone_set('Europe/Vilnius');
$nav = ['parkas'=>'Apie parką', 'erdves'=>'Erdvės','galerija'=>'Galerija','duk'=>'DUK','kontaktai'=>'Kontaktai'];
$photos = [
    21=>'Nausodė mėnesienoje', 'day-14.6'=>'Medinis lieptas virš tvenkinio',
    12=>'Šventinis stalas', 22=>'Vakaro šviesos', 'day-19.5'=>'Parkas nuo kito kranto',
    16=>'Švenčių salė', 23=>'Apšviestas takas', 'day-4.5'=>'Terasa saulėtą dieną',
];
$scenes = [[21],['day-4.5','day-14.6','day-19.5'],[12,16],[22]];
$fields = [
    'guests'=>['people','Svečiai','Svečių skaičius',['Iki 10','11–20','21–30','31–40','41–50','Daugiau nei 50']],
    'event'=>['glass','Renginio tipas','Pasirinkite',['Vestuvės','Gimtadienis','Krikštynos','Įmonės renginys','Kita šventė']]
];
$coordinates = '55.7266827,24.2634389';
$faq = [
'Ar galima likti nakvoti?'=>'Parkas nuomojamas be nakvynės. Renginio pradžią ir pabaigą aptarsime derindami datą.',
'Kiek kainuoja nuoma?'=>'Dėl pasiūlymo skambinkite arba parašykite mums. Nurodykite datą, svečių skaičių ir kokią šventę planuojate.',
'Kaip rezervuoti datą?'=>'Susisiekite telefonu arba el. paštu. Datą patvirtinsime asmeniškai, suderinę renginio detales.',
'Kur rasti parką?'=>'Mūsų adresas – Trakų g. 21, Nausodė, Panevėžio rajonas. Nuorodą į žemėlapį rasite kontaktuose.'];
require __DIR__.'/../views/components/icons.php';
require __DIR__.'/../views/site/home.php';
