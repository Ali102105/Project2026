<?php

use App\Models\LeverancierModel;

test('een geldig mobiel nummer wordt geaccepteerd', function () {
    $model = new LeverancierModel();

    expect($model->isMobielGeldig('06-39398825'))
        ->toBeTrue();
});

test('een ongeldig mobiel nummer wordt geweigerd', function () {
    $model = new LeverancierModel();

    expect($model->isMobielGeldig('123456'))
        ->toBeFalse();
});