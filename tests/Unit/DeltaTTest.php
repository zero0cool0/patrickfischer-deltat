<?php

namespace PatrickFischer\DeltaT\Tests\Unit;

use Carbon\Carbon;
use PatrickFischer\DeltaT\DeltaT;
use PatrickFischer\DeltaT\DeltaTLookupSource;
use PatrickFischer\DeltaT\Time;
use PHPUnit\Framework\TestCase;

class DeltaTTest extends TestCase
{

    public function test_deltat()
    {
        // 2026-06-08 17:22:18.0 +00:00
        $c = Carbon::createFromTimestamp(1780939338);
        $r = DeltaT::lookup(Time::mjdFromCarbon($c));
        $this->assertEquals($r->source, DeltaTLookupSource::USNOMeasured);
        $this->assertEquals(69.1662, $r->value);

        $c = Carbon::create(2010, 8, 2, 12, 0, 0);
        $r = DeltaT::lookup(Time::mjdFromCarbon($c));
        $this->assertEquals($r->source, DeltaTLookupSource::USNOMeasured);
        $this->assertEquals(66.2335, $r->value);

        // predicated, this is likely to change
        $c = Carbon::create(2029, 2, 2, 12, 0, 0);
        $r = DeltaT::lookup(Time::mjdFromCarbon($c));
        $this->assertEquals($r->source, DeltaTLookupSource::USNOPredicted);
        $this->assertEquals(69.63, $r->value);

        // historical
        $c = Carbon::create(1920, 2, 2, 12, 0, 0);
        $r = DeltaT::lookup(Time::mjdFromCarbon($c));
        $this->assertEquals($r->source, DeltaTLookupSource::USNOHistoric);
        $this->assertEquals(21.41, $r->value);

        $c = Carbon::create(1898, 2, 1, 12, 0, 0);
        $r = DeltaT::lookup(Time::mjdFromCarbon($c));
        $this->assertEquals($r->source, DeltaTLookupSource::USNOHistoric);
        $this->assertEquals(-4.68, $r->value);

        // Polynomincal
        $c = Carbon::create(1000, 7, 14, 12, 0, 0);
        $this->assertEqualsWithDelta(1571.1903692632, DeltaT::lookup(Time::mjdFromCarbon($c))->value, 1E-9);

        // IERS, likely to fail in later versions
        $c = Carbon::create(2027, 2, 1, 12, 0, 0);
        $r = DeltaT::lookup(Time::mjdFromCarbon($c));
        $this->assertEquals($r->source, DeltaTLookupSource::IERSBulltainA);
        $this->assertEquals(69.3448, $r->value);

        }
}
