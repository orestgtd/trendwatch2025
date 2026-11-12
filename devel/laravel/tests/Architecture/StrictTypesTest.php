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
