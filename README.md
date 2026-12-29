# Sodyba

Lietuviška vienos sodybos nuomos svetainė su vieša užklausos forma ir privačia administravimo aplinka adresu /admin. Numatyta galimybė vėliau prijungti daugiau nuomojamų objektų.

## Interaktyvus vaizdas

Slinkties perėjimus valdo `public/assets/js/site.js`. Vandens paviršių ir šviesos lūžį piešia `public/assets/js/water.js` naudodamas WebGL. Kai WebGL neprieinamas, lieka parko fotografija. Įjungus sumažinto judesio režimą, erdvių nuotraukos rodomos iš eilės.

## GitHub Pages

[Statinė demonstracija](https://justuxs.github.io/sodyba/) atnaujinama per GitHub Actions po kiekvieno push į main. Publikuojamas PHP sugeneruotas HTML ir public/assets turinys. Serverio logika vykdoma tik vietiniame PHP serveryje. Viešoji forma duomenų nesiunčia. Privatūs originalai į saugyklą neįtraukiami.

## Paleidimas

Projekto šaknyje paleiskite `php -S 127.0.0.1:8080 -t public` ir atverkite http://localhost:8080/.
