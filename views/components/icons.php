<?php
function icon(string $name): void {
    $paths = [
        'arrow'=>'M3 12h18m-7-7 7 7-7 7',
        'up'=>'M5 19 19 5M6 5h13v13',
        'pin'=>'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0M15 10a3 3 0 1 1-6 0 3 3 0 1 1 6 0',
        'play'=>'M7 4 20 12 7 20Z',
        'phone'=>'M7 3H4a2 2 0 0 0-2 2c1 9 8 16 17 17a2 2 0 0 0 2-2v-3l-5-2-2 2a16 16 0 0 1-7-7l2-2Z',
        'close'=>'M5 5l14 14M5 19 19 5','menu'=>'M2 8h20M2 16h20'
    ];
    echo '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="'.$paths[$name].'"/></svg>';
}
function brand():void { ?>
<a class="brand" aria-label="Nausodė – į pradžią" href="#pradzia"><svg aria-hidden="true" viewBox="0 0 60 48"><path d="M2 15Q19 14 29 24Q35 18 42 17L57 7Q50 20 39 24L52 24L40 28Q29 36 18 29L27 28Q17 20 2 15ZM26 21Q24 14 15 4Q30 9 34 18M6 36Q13 33 21 36T36 36T52 36M17 42Q22 41 27 43T43 42"/></svg><span>Nausodė<small>Poilsio parkas</small></span></a>
<?php }
