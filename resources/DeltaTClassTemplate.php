<?php

namespace PatrickFischer\DeltaT;

use PatrickFischer\DeltaT\Contracts\DeltaTProvider;

/**
 * DeltaT__SUFFIX__
 * 
 * Lookup deltaT by Modified Julian Date
 * Generated: __GENERATED_TIMESTAMP__
 * File hash: __FILE_HASH__
 */
class DeltaT__SUFFIX__ implements DeltaTProvider
{
    /**
     * @param float $mjd expressed as Modified Julian Date
     * @return ?float Result including delta T in seconds or null if outside range
     */
    public static function lookup(float $mjd): ?float
    {
        // __DATA__

        return null;
    }

    public static function getLowerInclusiveBound(): ?float
    {
        return null; // __LOWER__
    }

    public static function getUpperBound(): ?float
    {
        return null; // __UPPER__
    }

    public static function getSource(): DeltaTLookupSource
    {
        return DeltaTLookupSource::USNOHistoric; // __SOURCE __
    }
}
