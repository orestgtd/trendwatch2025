<?php

namespace Tests\Architecture;

arch(
    'layer uses strict types',
    function (string $layer) {
        expect("App\\{$layer}")->toUseStrictTypes();
    }
)->with([
    'Application',
    'Domain',
    'Foundation',
    'Infrastructure',
    'Presentation',
]);

// Catch-all in case a layer gets missed from the with in previous test
arch(
    'all application code uses strict types',
    function () {
        expect('App')->toUseStrictTypes();
    }
);
