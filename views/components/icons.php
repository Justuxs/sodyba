<?php
function icon(string $name): void {
    $paths = [
        'arrow'=>'M3 12h18m-7-7 7 7-7 7',
        'up'=>'M5 19 19 5M6 5h13v13',
        'pin'=>'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0M15 10a3 3 0 1 1-6 0 3 3 0 1 1 6 0',
        'play'=>'M7 4 20 12 7 20Z',
        'date'=>'M5 5h14q2 0 2 2v12q0 2-2 2H5q-2 0-2-2V7q0-2 2-2M7 3v4m10-4v4M3 10h18',
        'people'=>'M15 21v-2a6 5 0 0 0-12 0v2M13 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0M17 3a4 4 0 0 1 0 8m1 3q4 1 4 6',
        'glass'=>'M5 3h14l-2 7a5.2 5.2 0 0 1-10 0L5 3M7 8h10m-5 6v7m-4 0h8',
        'down'=>'M6 9l6 6 6-6','close'=>'M5 5l14 14M5 19 19 5','menu'=>'M2 8h20M2 16h20'
    ];
    echo '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="'.$paths[$name].'"/></svg>';
}
function brand():void { ?>
<a class="brand" aria-label="Nausodė – į pradžią" href="#pradzia"><svg aria-hidden="true" viewBox="0 0 60 48"><path d="M2 15Q19 14 29 24Q35 18 42 17L57 7Q50 20 39 24L52 24L40 28Q29 36 18 29L27 28Q17 20 2 15ZM26 21Q24 14 15 4Q30 9 34 18M6 36Q13 33 21 36T36 36T52 36M17 42Q22 41 27 43T43 42"/></svg><span>Nausodė<small>Poilsio parkas</small></span></a>
<?php }
