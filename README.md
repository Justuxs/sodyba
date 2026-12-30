# Sodyba

Poilsio parko „Nausodė“ svetainė. Rezervacijos priimamos tik telefonu. Rezervacijos skiltis ir kontaktai naudoja tą patį numerį iš `public/index.php`.

## Interaktyvus vaizdas

Slinkties perėjimus valdo `public/assets/js/site.js`. Vandens paviršių ir šviesos lūžį piešia `public/assets/js/water.js` naudodamas WebGL. Kai WebGL neprieinamas, lieka parko fotografija. Įjungus sumažinto judesio režimą, erdvių nuotraukos rodomos iš eilės.

## GitHub Pages

[Statinė demonstracija](https://justuxs.github.io/sodyba/) publikuojama per GitHub Pages iš gh-pages šakos. Atskirą main šakos Actions procesą blokuoja GitHub paskyros atsiskaitymo problema. Kol kas demonstracijai atnaujinti reikia sugeneruoti HTML ir atnaujinti gh-pages šaką. Publikuojamas PHP sugeneruotas HTML ir public/assets turinys. Serverio logika vykdoma tik vietiniame PHP serveryje. Privatūs originalai į saugyklą neįtraukiami.

## Švenčių istorijos

Vietinis adresas – http://localhost:8080/istorijos/. Abu puslapiai naudoja įrašus ir parko „Facebook“ adresą iš `app/stories.php`. Trys pagrindinio puslapio istorijos ir galerijos nuotraukos parenkamos faile `public/index.php`. Datos žymi įrašų publikavimą, nepatvirtintos datos praleidžiamos. Kiekviena istorija turi nuorodą į parko įrašą arba albumo nuotrauką. Iš vaizdo įrašų atrinkti statiški kadrai. Statinei peržiūrai šis puslapis generuojamas į istorijos/index.html.

## Paleidimas

Projekto šaknyje paleiskite `php -S 127.0.0.1:8080 -t public` ir atverkite http://localhost:8080/.
