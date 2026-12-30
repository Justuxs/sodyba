<?php
declare(strict_types=1);
if (!empty($_SERVER['PATH_INFO'])) {
    http_response_code(404);
    exit('Puslapis nerastas.');
}

date_default_timezone_set('Europe/Vilnius');
$nav = ['parkas'=>'Apie parką', 'erdves'=>'Erdvės','galerija'=>'Galerija','duk'=>'DUK','kontaktai'=>'Kontaktai'];
$photos = [
    21=>'Nausodė mėnesienoje', 'day-14.6'=>'Medinis lieptas virš tvenkinio',
    12=>'Šventinis stalas', 22=>'Vakaro šviesos', 'day-19.5'=>'Parkas nuo kito kranto',
    16=>'Švenčių salė', 23=>'Apšviestas takas', 'day-4.5'=>'Terasa saulėtą dieną',
];
$galleryIds = [16, 22, 12];
$scenes = [[21],['day-4.5','day-14.6','day-19.5'],[12,16],[22]];
$phone = '+370 611 19194';
$phoneHref = 'tel:'.str_replace(' ', '', $phone);
$coordinates = '55.7266827,24.2634389';
$faq = [
'Ar galima likti nakvoti?'=>'Parkas nuomojamas be nakvynės. Renginio pradžią ir pabaigą aptarsime derindami datą.',
'Kiek kainuoja nuoma?'=>'Paskambinkite ir pasakykite, kada planuojate šventę ir kiek svečių laukiate. Aptarsime nuomos kainą.',
'Kaip rezervuoti datą?'=>'Rezervacijas priimame tik telefonu. Paskambinę sužinosite, ar data laisva, ir galėsite ją rezervuoti.',
'Kaip atvykti į parką?'=>'Iš Panevėžio centro patogu atvykti su „Bolt“ arba taksi. Kelionės tikslu pasirinkite Trakų g. 21, Nausodė. Tikslų tašką rasite kontaktų žemėlapyje.'];
require __DIR__.'/../app/stories.php';
$featuredStories = array_filter($stories, static fn(array $story): bool =>
    in_array($story[0], ['saksofonas', 'kaledos', 'staigmena'], true)
);
require __DIR__.'/../views/components/icons.php';
require __DIR__.'/../views/site/home.php';
