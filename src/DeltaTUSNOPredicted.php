<?php

namespace PatrickFischer\DeltaT;

use PatrickFischer\DeltaT\Contracts\DeltaTProvider;

/**
 * DeltaTUSNOPredicted
 * 
 * Lookup deltaT by Modified Julian Date
 * Generated: 2027-01-02T08:02:36+00:00
 * File hash: https://maia.usno.navy.mil/ser7/deltat.preds: 2302f5e197c0b1f91d08ef8b40ee6076ca7c2695

 */
class DeltaTUSNOPredicted implements DeltaTProvider
{
    /**
     * @param float $mjd expressed as Modified Julian Date
     * @return ?float Result including delta T in seconds or null if outside range
     */
    public static function lookup(float $mjd): ?float
    {
        if ($mjd >= 59762 && $mjd < 59853) { // 2022.50
          return 69.29;
        }
        else if ($mjd >= 59853 && $mjd < 59945) { // 2022.75
          return 69.21;
        }
        else if ($mjd >= 59945 && $mjd < 60036) { // 2023.00
          return 69.21;
        }
        else if ($mjd >= 60036 && $mjd < 60127) { // 2023.25
          return 69.20;
        }
        else if ($mjd >= 60127 && $mjd < 60219) { // 2023.50
          return 69.18;
        }
        else if ($mjd >= 60219 && $mjd < 60310) { // 2023.75
          return 69.11;
        }
        else if ($mjd >= 60310 && $mjd < 60401) { // 2024.00
          return 69.11;
        }
        else if ($mjd >= 60401 && $mjd < 60493) { // 2024.25
          return 69.11;
        }
        else if ($mjd >= 60493 && $mjd < 60584) { // 2024.50
          return 69.10;
        }
        else if ($mjd >= 60584 && $mjd < 60675) { // 2024.75
          return 69.03;
        }
        else if ($mjd >= 60675 && $mjd < 60767) { // 2025.00
          return 69.04;
        }
        else if ($mjd >= 60767 && $mjd < 60858) { // 2025.25
          return 69.07;
        }
        else if ($mjd >= 60858 && $mjd < 60949) { // 2025.50
          return 69.06;
        }
        else if ($mjd >= 60949 && $mjd < 61041) { // 2025.75
          return 69.01;
        }
        else if ($mjd >= 61041 && $mjd < 61132) { // 2026.00
          return 69.05;
        }
        else if ($mjd >= 61132 && $mjd < 61223) { // 2026.25
          return 69.09;
        }
        else if ($mjd >= 61223 && $mjd < 61314) { // 2026.50
          return 69.11;
        }
        else if ($mjd >= 61314 && $mjd < 61406) { // 2026.75
          return 69.09;
        }
        else if ($mjd >= 61406 && $mjd < 61497) { // 2027.00
          return 69.14;
        }
        else if ($mjd >= 61497 && $mjd < 61588) { // 2027.25
          return 69.21;
        }
        else if ($mjd >= 61588 && $mjd < 61680) { // 2027.50
          return 69.26;
        }
        else if ($mjd >= 61680 && $mjd < 61771) { // 2027.75
          return 69.26;
        }
        else if ($mjd >= 61771 && $mjd < 61862) { // 2028.00
          return 69.34;
        }
        else if ($mjd >= 61862 && $mjd < 61954) { // 2028.25
          return 69.44;
        }
        else if ($mjd >= 61954 && $mjd < 62045) { // 2028.50
          return 69.51;
        }
        else if ($mjd >= 62045 && $mjd < 62136) { // 2028.75
          return 69.54;
        }
        else if ($mjd >= 62136 && $mjd < 62228) { // 2029.00
          return 69.63;
        }
        else if ($mjd >= 62228 && $mjd < 62319) { // 2029.25
          return 69.75;
        }
        else if ($mjd >= 62319 && $mjd < 62410) { // 2029.50
          return 69.83;
        }
        else if ($mjd >= 62410 && $mjd < 62502) { // 2029.75
          return 69.87;
        }
        else if ($mjd >= 62502 && $mjd < 62593) { // 2030.00
          return 69.97;
        }
        else if ($mjd >= 62593 && $mjd < 62684) { // 2030.25
          return 70.08;
        }
        else if ($mjd >= 62684 && $mjd < 62775) { // 2030.50
          return 70.17;
        }
        else if ($mjd >= 62775 && $mjd < 62867) { // 2030.75
          return 70.21;
        }
        else if ($mjd >= 62867 && $mjd < 62958) { // 2031.00
          return 70.32;
        }
        else if ($mjd >= 62958 && $mjd < 63049) { // 2031.25
          return 70.42;
        }
        else if ($mjd >= 63049 && $mjd < 63141) { // 2031.50
          return 70.51;
        }
        else if ($mjd >= 63141 && $mjd < 63232) { // 2031.75
          return 70.53;
        }
        else if ($mjd >= 63232 && $mjd < 63323) { // 2032.00
          return 70.62;
        }
        else if ($mjd >= 63323 && $mjd < 63415) { // 2032.25
          return 70.72;
        }
        else if ($mjd >= 63415 && $mjd < 63506) { // 2032.50
          return 70.82;
        }
        else if ($mjd >= 63506 && $mjd < 63597) { // 2032.75
          return 70.86;
        }
        else if ($mjd >= 63597 && $mjd < 63689) { // 2033.00
          return 70.98;
        }
        else if ($mjd >= 63689 && $mjd < 63780) { // 2033.25
          return 71.10;
        }
        else if ($mjd >= 63780 && $mjd < 63871) { // 2033.50
          return 71.20;
        }


        return null;
    }

    public static function getLowerInclusiveBound(): ?float
    {
        return 59762;
    }

    public static function getUpperBound(): ?float
    {
        return 63871;
    }

    public static function getSource(): DeltaTLookupSource
    {
        return DeltaTLookupSource::USNOPredicted;
    }
}
