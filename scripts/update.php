<?php

include __DIR__ . '/../vendor/autoload.php';

(new PatrickFischer\DeltaT\Services\UpdateIERS())->run();
(new PatrickFischer\DeltaT\Services\UpdateUSNO())->run();



