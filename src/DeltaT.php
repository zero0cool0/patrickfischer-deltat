<?php

namespace PatrickFischer\DeltaT;

use Carbon\Carbon;
use Carbon\CarbonImmutable;

class DeltaT
{
    /**
     * Lookup delta T by Modified Julian Date
     * USNO data sources (measured, predicted and historical, in that order) take precedence,
     * followed by a simple polynominal expression that covers all dates outside the USNO
     * 
     * @param float|Carbon|CarbonImmutable $date expressed as modified julian date or Carbon object
     * @return DeltaTLookupResult Result including delta T in seconds and the calculation/lookup source
     */
    public static function lookup(float|Carbon|CarbonImmutable $date): DeltaTLookupResult
    {
        $mjd = null;
        if (is_a($date, Carbon::class) || is_a($date, CarbonImmutable::class)) {
            $mjd = Time::mjdFromCarbon($date);
        } else {
            $mjd = $date;
        }

        $classes = [DeltaTUSNOMeasured::class, DeltaTIERSBulltainA::class, DeltaTUSNOPredicted::class, DeltaTUSNOHistoric::class];

        /** @var class-string<\PatrickFischer\DeltaT\Contracts\DeltaTProvider> $class */
        foreach($classes as $class) {
            if ($mjd >= $class::getLowerInclusiveBound() && $mjd < $class::getUpperBound()) {
                return new DeltaTLookupResult($class::lookup($mjd), $class::getSource());
            }
        }

        // The Ultimate Fallback
        if (!is_a($date, Carbon::class)) {
            $date = Time::carbonFromMjd($mjd, "UTC");
        }

        $delta_t = DeltaTPolynominal::forYearAndMonth($date->year, $date->month);
        return new DeltaTLookupResult($delta_t, DeltaTLookupSource::Polynominal);
    }
}