<?php

namespace PatrickFischer\DeltaT\Contracts;

use PatrickFischer\DeltaT\DeltaTLookupSource;

interface DeltaTProvider
{
    public static function lookup(float $mjd): ?float;
    public static function getLowerInclusiveBound(): ?float;
    public static function getUpperBound(): ?float;
    public static function getSource(): DeltaTLookupSource;
}