<?php

namespace PatrickFischer\DeltaT;

use PatrickFischer\DeltaT\Contracts\DeltaTProvider;

/**
 * DeltaTUSNOMeasured
 * 
 * Lookup deltaT by Modified Julian Date
 * Generated: 2027-01-02T08:02:35+00:00
 * File hash: https://maia.usno.navy.mil/ser7/deltat.data: a5ade99a34db9ca5efa45f0e2e5ce89ef07fb8f8

 */
class DeltaTUSNOMeasured implements DeltaTProvider
{
    /**
     * @param float $mjd expressed as Modified Julian Date
     * @return ?float Result including delta T in seconds or null if outside range
     */
    public static function lookup(float $mjd): ?float
    {
        if ($mjd >= 41714 && $mjd < 41742) { // 1.2.1973
          return 43.4724;
        }
        else if ($mjd >= 41742 && $mjd < 41773) { // 1.3.1973
          return 43.5648;
        }
        else if ($mjd >= 41773 && $mjd < 41803) { // 1.4.1973
          return 43.6737;
        }
        else if ($mjd >= 41803 && $mjd < 41834) { // 1.5.1973
          return 43.7782;
        }
        else if ($mjd >= 41834 && $mjd < 41864) { // 1.6.1973
          return 43.8763;
        }
        else if ($mjd >= 41864 && $mjd < 41895) { // 1.7.1973
          return 43.9562;
        }
        else if ($mjd >= 41895 && $mjd < 41926) { // 1.8.1973
          return 44.0315;
        }
        else if ($mjd >= 41926 && $mjd < 41956) { // 1.9.1973
          return 44.1132;
        }
        else if ($mjd >= 41956 && $mjd < 41987) { // 1.10.1973
          return 44.1982;
        }
        else if ($mjd >= 41987 && $mjd < 42017) { // 1.11.1973
          return 44.2952;
        }
        else if ($mjd >= 42017 && $mjd < 42048) { // 1.12.1973
          return 44.3936;
        }
        else if ($mjd >= 42048 && $mjd < 42079) { // 1.1.1974
          return 44.4841;
        }
        else if ($mjd >= 42079 && $mjd < 42107) { // 1.2.1974
          return 44.5646;
        }
        else if ($mjd >= 42107 && $mjd < 42138) { // 1.3.1974
          return 44.6425;
        }
        else if ($mjd >= 42138 && $mjd < 42168) { // 1.4.1974
          return 44.7386;
        }
        else if ($mjd >= 42168 && $mjd < 42199) { // 1.5.1974
          return 44.8370;
        }
        else if ($mjd >= 42199 && $mjd < 42229) { // 1.6.1974
          return 44.9302;
        }
        else if ($mjd >= 42229 && $mjd < 42260) { // 1.7.1974
          return 44.9986;
        }
        else if ($mjd >= 42260 && $mjd < 42291) { // 1.8.1974
          return 45.0584;
        }
        else if ($mjd >= 42291 && $mjd < 42321) { // 1.9.1974
          return 45.1284;
        }
        else if ($mjd >= 42321 && $mjd < 42352) { // 1.10.1974
          return 45.2064;
        }
        else if ($mjd >= 42352 && $mjd < 42382) { // 1.11.1974
          return 45.2980;
        }
        else if ($mjd >= 42382 && $mjd < 42413) { // 1.12.1974
          return 45.3897;
        }
        else if ($mjd >= 42413 && $mjd < 42444) { // 1.1.1975
          return 45.4761;
        }
        else if ($mjd >= 42444 && $mjd < 42472) { // 1.2.1975
          return 45.5632;
        }
        else if ($mjd >= 42472 && $mjd < 42503) { // 1.3.1975
          return 45.6450;
        }
        else if ($mjd >= 42503 && $mjd < 42533) { // 1.4.1975
          return 45.7375;
        }
        else if ($mjd >= 42533 && $mjd < 42564) { // 1.5.1975
          return 45.8284;
        }
        else if ($mjd >= 42564 && $mjd < 42594) { // 1.6.1975
          return 45.9133;
        }
        else if ($mjd >= 42594 && $mjd < 42625) { // 1.7.1975
          return 45.9820;
        }
        else if ($mjd >= 42625 && $mjd < 42656) { // 1.8.1975
          return 46.0407;
        }
        else if ($mjd >= 42656 && $mjd < 42686) { // 1.9.1975
          return 46.1067;
        }
        else if ($mjd >= 42686 && $mjd < 42717) { // 1.10.1975
          return 46.1825;
        }
        else if ($mjd >= 42717 && $mjd < 42747) { // 1.11.1975
          return 46.2789;
        }
        else if ($mjd >= 42747 && $mjd < 42778) { // 1.12.1975
          return 46.3713;
        }
        else if ($mjd >= 42778 && $mjd < 42809) { // 1.1.1976
          return 46.4567;
        }
        else if ($mjd >= 42809 && $mjd < 42838) { // 1.2.1976
          return 46.5445;
        }
        else if ($mjd >= 42838 && $mjd < 42869) { // 1.3.1976
          return 46.6311;
        }
        else if ($mjd >= 42869 && $mjd < 42899) { // 1.4.1976
          return 46.7302;
        }
        else if ($mjd >= 42899 && $mjd < 42930) { // 1.5.1976
          return 46.8284;
        }
        else if ($mjd >= 42930 && $mjd < 42960) { // 1.6.1976
          return 46.9247;
        }
        else if ($mjd >= 42960 && $mjd < 42991) { // 1.7.1976
          return 46.9970;
        }
        else if ($mjd >= 42991 && $mjd < 43022) { // 1.8.1976
          return 47.0709;
        }
        else if ($mjd >= 43022 && $mjd < 43052) { // 1.9.1976
          return 47.1451;
        }
        else if ($mjd >= 43052 && $mjd < 43083) { // 1.10.1976
          return 47.2362;
        }
        else if ($mjd >= 43083 && $mjd < 43113) { // 1.11.1976
          return 47.3413;
        }
        else if ($mjd >= 43113 && $mjd < 43144) { // 1.12.1976
          return 47.4319;
        }
        else if ($mjd >= 43144 && $mjd < 43175) { // 1.1.1977
          return 47.5214;
        }
        else if ($mjd >= 43175 && $mjd < 43203) { // 1.2.1977
          return 47.6049;
        }
        else if ($mjd >= 43203 && $mjd < 43234) { // 1.3.1977
          return 47.6837;
        }
        else if ($mjd >= 43234 && $mjd < 43264) { // 1.4.1977
          return 47.7781;
        }
        else if ($mjd >= 43264 && $mjd < 43295) { // 1.5.1977
          return 47.8771;
        }
        else if ($mjd >= 43295 && $mjd < 43325) { // 1.6.1977
          return 47.9687;
        }
        else if ($mjd >= 43325 && $mjd < 43356) { // 1.7.1977
          return 48.0348;
        }
        else if ($mjd >= 43356 && $mjd < 43387) { // 1.8.1977
          return 48.0942;
        }
        else if ($mjd >= 43387 && $mjd < 43417) { // 1.9.1977
          return 48.1608;
        }
        else if ($mjd >= 43417 && $mjd < 43448) { // 1.10.1977
          return 48.2460;
        }
        else if ($mjd >= 43448 && $mjd < 43478) { // 1.11.1977
          return 48.3439;
        }
        else if ($mjd >= 43478 && $mjd < 43509) { // 1.12.1977
          return 48.4355;
        }
        else if ($mjd >= 43509 && $mjd < 43540) { // 1.1.1978
          return 48.5344;
        }
        else if ($mjd >= 43540 && $mjd < 43568) { // 1.2.1978
          return 48.6325;
        }
        else if ($mjd >= 43568 && $mjd < 43599) { // 1.3.1978
          return 48.7294;
        }
        else if ($mjd >= 43599 && $mjd < 43629) { // 1.4.1978
          return 48.8365;
        }
        else if ($mjd >= 43629 && $mjd < 43660) { // 1.5.1978
          return 48.9353;
        }
        else if ($mjd >= 43660 && $mjd < 43690) { // 1.6.1978
          return 49.0319;
        }
        else if ($mjd >= 43690 && $mjd < 43721) { // 1.7.1978
          return 49.1013;
        }
        else if ($mjd >= 43721 && $mjd < 43752) { // 1.8.1978
          return 49.1591;
        }
        else if ($mjd >= 43752 && $mjd < 43782) { // 1.9.1978
          return 49.2286;
        }
        else if ($mjd >= 43782 && $mjd < 43813) { // 1.10.1978
          return 49.3070;
        }
        else if ($mjd >= 43813 && $mjd < 43843) { // 1.11.1978
          return 49.4018;
        }
        else if ($mjd >= 43843 && $mjd < 43874) { // 1.12.1978
          return 49.4945;
        }
        else if ($mjd >= 43874 && $mjd < 43905) { // 1.1.1979
          return 49.5861;
        }
        else if ($mjd >= 43905 && $mjd < 43933) { // 1.2.1979
          return 49.6805;
        }
        else if ($mjd >= 43933 && $mjd < 43964) { // 1.3.1979
          return 49.7602;
        }
        else if ($mjd >= 43964 && $mjd < 43994) { // 1.4.1979
          return 49.8556;
        }
        else if ($mjd >= 43994 && $mjd < 44025) { // 1.5.1979
          return 49.9489;
        }
        else if ($mjd >= 44025 && $mjd < 44055) { // 1.6.1979
          return 50.0347;
        }
        else if ($mjd >= 44055 && $mjd < 44086) { // 1.7.1979
          return 50.1019;
        }
        else if ($mjd >= 44086 && $mjd < 44117) { // 1.8.1979
          return 50.1622;
        }
        else if ($mjd >= 44117 && $mjd < 44147) { // 1.9.1979
          return 50.2260;
        }
        else if ($mjd >= 44147 && $mjd < 44178) { // 1.10.1979
          return 50.2968;
        }
        else if ($mjd >= 44178 && $mjd < 44208) { // 1.11.1979
          return 50.3831;
        }
        else if ($mjd >= 44208 && $mjd < 44239) { // 1.12.1979
          return 50.4599;
        }
        else if ($mjd >= 44239 && $mjd < 44270) { // 1.1.1980
          return 50.5387;
        }
        else if ($mjd >= 44270 && $mjd < 44299) { // 1.2.1980
          return 50.6160;
        }
        else if ($mjd >= 44299 && $mjd < 44330) { // 1.3.1980
          return 50.6866;
        }
        else if ($mjd >= 44330 && $mjd < 44360) { // 1.4.1980
          return 50.7658;
        }
        else if ($mjd >= 44360 && $mjd < 44391) { // 1.5.1980
          return 50.8454;
        }
        else if ($mjd >= 44391 && $mjd < 44421) { // 1.6.1980
          return 50.9187;
        }
        else if ($mjd >= 44421 && $mjd < 44452) { // 1.7.1980
          return 50.9761;
        }
        else if ($mjd >= 44452 && $mjd < 44483) { // 1.8.1980
          return 51.0278;
        }
        else if ($mjd >= 44483 && $mjd < 44513) { // 1.9.1980
          return 51.0843;
        }
        else if ($mjd >= 44513 && $mjd < 44544) { // 1.10.1980
          return 51.1538;
        }
        else if ($mjd >= 44544 && $mjd < 44574) { // 1.11.1980
          return 51.2319;
        }
        else if ($mjd >= 44574 && $mjd < 44605) { // 1.12.1980
          return 51.3063;
        }
        else if ($mjd >= 44605 && $mjd < 44636) { // 1.1.1981
          return 51.3808;
        }
        else if ($mjd >= 44636 && $mjd < 44664) { // 1.2.1981
          return 51.4526;
        }
        else if ($mjd >= 44664 && $mjd < 44695) { // 1.3.1981
          return 51.5160;
        }
        else if ($mjd >= 44695 && $mjd < 44725) { // 1.4.1981
          return 51.5985;
        }
        else if ($mjd >= 44725 && $mjd < 44756) { // 1.5.1981
          return 51.6809;
        }
        else if ($mjd >= 44756 && $mjd < 44786) { // 1.6.1981
          return 51.7573;
        }
        else if ($mjd >= 44786 && $mjd < 44817) { // 1.7.1981
          return 51.8133;
        }
        else if ($mjd >= 44817 && $mjd < 44848) { // 1.8.1981
          return 51.8532;
        }
        else if ($mjd >= 44848 && $mjd < 44878) { // 1.9.1981
          return 51.9014;
        }
        else if ($mjd >= 44878 && $mjd < 44909) { // 1.10.1981
          return 51.9603;
        }
        else if ($mjd >= 44909 && $mjd < 44939) { // 1.11.1981
          return 52.0328;
        }
        else if ($mjd >= 44939 && $mjd < 44970) { // 1.12.1981
          return 52.0985;
        }
        else if ($mjd >= 44970 && $mjd < 45001) { // 1.1.1982
          return 52.1668;
        }
        else if ($mjd >= 45001 && $mjd < 45029) { // 1.2.1982
          return 52.2316;
        }
        else if ($mjd >= 45029 && $mjd < 45060) { // 1.3.1982
          return 52.2938;
        }
        else if ($mjd >= 45060 && $mjd < 45090) { // 1.4.1982
          return 52.3680;
        }
        else if ($mjd >= 45090 && $mjd < 45121) { // 1.5.1982
          return 52.4465;
        }
        else if ($mjd >= 45121 && $mjd < 45151) { // 1.6.1982
          return 52.5180;
        }
        else if ($mjd >= 45151 && $mjd < 45182) { // 1.7.1982
          return 52.5751;
        }
        else if ($mjd >= 45182 && $mjd < 45213) { // 1.8.1982
          return 52.6178;
        }
        else if ($mjd >= 45213 && $mjd < 45243) { // 1.9.1982
          return 52.6668;
        }
        else if ($mjd >= 45243 && $mjd < 45274) { // 1.10.1982
          return 52.7340;
        }
        else if ($mjd >= 45274 && $mjd < 45304) { // 1.11.1982
          return 52.8056;
        }
        else if ($mjd >= 45304 && $mjd < 45335) { // 1.12.1982
          return 52.8792;
        }
        else if ($mjd >= 45335 && $mjd < 45366) { // 1.1.1983
          return 52.9565;
        }
        else if ($mjd >= 45366 && $mjd < 45394) { // 1.2.1983
          return 53.0445;
        }
        else if ($mjd >= 45394 && $mjd < 45425) { // 1.3.1983
          return 53.1268;
        }
        else if ($mjd >= 45425 && $mjd < 45455) { // 1.4.1983
          return 53.2197;
        }
        else if ($mjd >= 45455 && $mjd < 45486) { // 1.5.1983
          return 53.3024;
        }
        else if ($mjd >= 45486 && $mjd < 45516) { // 1.6.1983
          return 53.3747;
        }
        else if ($mjd >= 45516 && $mjd < 45547) { // 1.7.1983
          return 53.4335;
        }
        else if ($mjd >= 45547 && $mjd < 45578) { // 1.8.1983
          return 53.4778;
        }
        else if ($mjd >= 45578 && $mjd < 45608) { // 1.9.1983
          return 53.5300;
        }
        else if ($mjd >= 45608 && $mjd < 45639) { // 1.10.1983
          return 53.5845;
        }
        else if ($mjd >= 45639 && $mjd < 45669) { // 1.11.1983
          return 53.6523;
        }
        else if ($mjd >= 45669 && $mjd < 45700) { // 1.12.1983
          return 53.7256;
        }
        else if ($mjd >= 45700 && $mjd < 45731) { // 1.1.1984
          return 53.7882;
        }
        else if ($mjd >= 45731 && $mjd < 45760) { // 1.2.1984
          return 53.8367;
        }
        else if ($mjd >= 45760 && $mjd < 45791) { // 1.3.1984
          return 53.8830;
        }
        else if ($mjd >= 45791 && $mjd < 45821) { // 1.4.1984
          return 53.9443;
        }
        else if ($mjd >= 45821 && $mjd < 45852) { // 1.5.1984
          return 54.0042;
        }
        else if ($mjd >= 45852 && $mjd < 45882) { // 1.6.1984
          return 54.0536;
        }
        else if ($mjd >= 45882 && $mjd < 45913) { // 1.7.1984
          return 54.0856;
        }
        else if ($mjd >= 45913 && $mjd < 45944) { // 1.8.1984
          return 54.1084;
        }
        else if ($mjd >= 45944 && $mjd < 45974) { // 1.9.1984
          return 54.1463;
        }
        else if ($mjd >= 45974 && $mjd < 46005) { // 1.10.1984
          return 54.1914;
        }
        else if ($mjd >= 46005 && $mjd < 46035) { // 1.11.1984
          return 54.2452;
        }
        else if ($mjd >= 46035 && $mjd < 46066) { // 1.12.1984
          return 54.2958;
        }
        else if ($mjd >= 46066 && $mjd < 46097) { // 1.1.1985
          return 54.3427;
        }
        else if ($mjd >= 46097 && $mjd < 46125) { // 1.2.1985
          return 54.3911;
        }
        else if ($mjd >= 46125 && $mjd < 46156) { // 1.3.1985
          return 54.4320;
        }
        else if ($mjd >= 46156 && $mjd < 46186) { // 1.4.1985
          return 54.4898;
        }
        else if ($mjd >= 46186 && $mjd < 46217) { // 1.5.1985
          return 54.5456;
        }
        else if ($mjd >= 46217 && $mjd < 46247) { // 1.6.1985
          return 54.5977;
        }
        else if ($mjd >= 46247 && $mjd < 46278) { // 1.7.1985
          return 54.6355;
        }
        else if ($mjd >= 46278 && $mjd < 46309) { // 1.8.1985
          return 54.6532;
        }
        else if ($mjd >= 46309 && $mjd < 46339) { // 1.9.1985
          return 54.6776;
        }
        else if ($mjd >= 46339 && $mjd < 46370) { // 1.10.1985
          return 54.7174;
        }
        else if ($mjd >= 46370 && $mjd < 46400) { // 1.11.1985
          return 54.7741;
        }
        else if ($mjd >= 46400 && $mjd < 46431) { // 1.12.1985
          return 54.8253;
        }
        else if ($mjd >= 46431 && $mjd < 46462) { // 1.1.1986
          return 54.8713;
        }
        else if ($mjd >= 46462 && $mjd < 46490) { // 1.2.1986
          return 54.9161;
        }
        else if ($mjd >= 46490 && $mjd < 46521) { // 1.3.1986
          return 54.9581;
        }
        else if ($mjd >= 46521 && $mjd < 46551) { // 1.4.1986
          return 54.9997;
        }
        else if ($mjd >= 46551 && $mjd < 46582) { // 1.5.1986
          return 55.0476;
        }
        else if ($mjd >= 46582 && $mjd < 46612) { // 1.6.1986
          return 55.0912;
        }
        else if ($mjd >= 46612 && $mjd < 46643) { // 1.7.1986
          return 55.1132;
        }
        else if ($mjd >= 46643 && $mjd < 46674) { // 1.8.1986
          return 55.1328;
        }
        else if ($mjd >= 46674 && $mjd < 46704) { // 1.9.1986
          return 55.1532;
        }
        else if ($mjd >= 46704 && $mjd < 46735) { // 1.10.1986
          return 55.1898;
        }
        else if ($mjd >= 46735 && $mjd < 46765) { // 1.11.1986
          return 55.2416;
        }
        else if ($mjd >= 46765 && $mjd < 46796) { // 1.12.1986
          return 55.2838;
        }
        else if ($mjd >= 46796 && $mjd < 46827) { // 1.1.1987
          return 55.3222;
        }
        else if ($mjd >= 46827 && $mjd < 46855) { // 1.2.1987
          return 55.3613;
        }
        else if ($mjd >= 46855 && $mjd < 46886) { // 1.3.1987
          return 55.4063;
        }
        else if ($mjd >= 46886 && $mjd < 46916) { // 1.4.1987
          return 55.4629;
        }
        else if ($mjd >= 46916 && $mjd < 46947) { // 1.5.1987
          return 55.5111;
        }
        else if ($mjd >= 46947 && $mjd < 46977) { // 1.6.1987
          return 55.5524;
        }
        else if ($mjd >= 46977 && $mjd < 47008) { // 1.7.1987
          return 55.5812;
        }
        else if ($mjd >= 47008 && $mjd < 47039) { // 1.8.1987
          return 55.6004;
        }
        else if ($mjd >= 47039 && $mjd < 47069) { // 1.9.1987
          return 55.6262;
        }
        else if ($mjd >= 47069 && $mjd < 47100) { // 1.10.1987
          return 55.6656;
        }
        else if ($mjd >= 47100 && $mjd < 47130) { // 1.11.1987
          return 55.7168;
        }
        else if ($mjd >= 47130 && $mjd < 47161) { // 1.12.1987
          return 55.7698;
        }
        else if ($mjd >= 47161 && $mjd < 47192) { // 1.1.1988
          return 55.8197;
        }
        else if ($mjd >= 47192 && $mjd < 47221) { // 1.2.1988
          return 55.8615;
        }
        else if ($mjd >= 47221 && $mjd < 47252) { // 1.3.1988
          return 55.9130;
        }
        else if ($mjd >= 47252 && $mjd < 47282) { // 1.4.1988
          return 55.9663;
        }
        else if ($mjd >= 47282 && $mjd < 47313) { // 1.5.1988
          return 56.0220;
        }
        else if ($mjd >= 47313 && $mjd < 47343) { // 1.6.1988
          return 56.0700;
        }
        else if ($mjd >= 47343 && $mjd < 47374) { // 1.7.1988
          return 56.0939;
        }
        else if ($mjd >= 47374 && $mjd < 47405) { // 1.8.1988
          return 56.1105;
        }
        else if ($mjd >= 47405 && $mjd < 47435) { // 1.9.1988
          return 56.1314;
        }
        else if ($mjd >= 47435 && $mjd < 47466) { // 1.10.1988
          return 56.1611;
        }
        else if ($mjd >= 47466 && $mjd < 47496) { // 1.11.1988
          return 56.2068;
        }
        else if ($mjd >= 47496 && $mjd < 47527) { // 1.12.1988
          return 56.2583;
        }
        else if ($mjd >= 47527 && $mjd < 47558) { // 1.1.1989
          return 56.3000;
        }
        else if ($mjd >= 47558 && $mjd < 47586) { // 1.2.1989
          return 56.3399;
        }
        else if ($mjd >= 47586 && $mjd < 47617) { // 1.3.1989
          return 56.3790;
        }
        else if ($mjd >= 47617 && $mjd < 47647) { // 1.4.1989
          return 56.4283;
        }
        else if ($mjd >= 47647 && $mjd < 47678) { // 1.5.1989
          return 56.4804;
        }
        else if ($mjd >= 47678 && $mjd < 47708) { // 1.6.1989
          return 56.5352;
        }
        else if ($mjd >= 47708 && $mjd < 47739) { // 1.7.1989
          return 56.5697;
        }
        else if ($mjd >= 47739 && $mjd < 47770) { // 1.8.1989
          return 56.5983;
        }
        else if ($mjd >= 47770 && $mjd < 47800) { // 1.9.1989
          return 56.6328;
        }
        else if ($mjd >= 47800 && $mjd < 47831) { // 1.10.1989
          return 56.6739;
        }
        else if ($mjd >= 47831 && $mjd < 47861) { // 1.11.1989
          return 56.7332;
        }
        else if ($mjd >= 47861 && $mjd < 47892) { // 1.12.1989
          return 56.7972;
        }
        else if ($mjd >= 47892 && $mjd < 47923) { // 1.1.1990
          return 56.8553;
        }
        else if ($mjd >= 47923 && $mjd < 47951) { // 1.2.1990
          return 56.9111;
        }
        else if ($mjd >= 47951 && $mjd < 47982) { // 1.3.1990
          return 56.9755;
        }
        else if ($mjd >= 47982 && $mjd < 48012) { // 1.4.1990
          return 57.0471;
        }
        else if ($mjd >= 48012 && $mjd < 48043) { // 1.5.1990
          return 57.1136;
        }
        else if ($mjd >= 48043 && $mjd < 48073) { // 1.6.1990
          return 57.1738;
        }
        else if ($mjd >= 48073 && $mjd < 48104) { // 1.7.1990
          return 57.2226;
        }
        else if ($mjd >= 48104 && $mjd < 48135) { // 1.8.1990
          return 57.2597;
        }
        else if ($mjd >= 48135 && $mjd < 48165) { // 1.9.1990
          return 57.3073;
        }
        else if ($mjd >= 48165 && $mjd < 48196) { // 1.10.1990
          return 57.3643;
        }
        else if ($mjd >= 48196 && $mjd < 48226) { // 1.11.1990
          return 57.4334;
        }
        else if ($mjd >= 48226 && $mjd < 48257) { // 1.12.1990
          return 57.5016;
        }
        else if ($mjd >= 48257 && $mjd < 48288) { // 1.1.1991
          return 57.5653;
        }
        else if ($mjd >= 48288 && $mjd < 48316) { // 1.2.1991
          return 57.6333;
        }
        else if ($mjd >= 48316 && $mjd < 48347) { // 1.3.1991
          return 57.6973;
        }
        else if ($mjd >= 48347 && $mjd < 48377) { // 1.4.1991
          return 57.7711;
        }
        else if ($mjd >= 48377 && $mjd < 48408) { // 1.5.1991
          return 57.8407;
        }
        else if ($mjd >= 48408 && $mjd < 48438) { // 1.6.1991
          return 57.9058;
        }
        else if ($mjd >= 48438 && $mjd < 48469) { // 1.7.1991
          return 57.9576;
        }
        else if ($mjd >= 48469 && $mjd < 48500) { // 1.8.1991
          return 57.9975;
        }
        else if ($mjd >= 48500 && $mjd < 48530) { // 1.9.1991
          return 58.0426;
        }
        else if ($mjd >= 48530 && $mjd < 48561) { // 1.10.1991
          return 58.1043;
        }
        else if ($mjd >= 48561 && $mjd < 48591) { // 1.11.1991
          return 58.1679;
        }
        else if ($mjd >= 48591 && $mjd < 48622) { // 1.12.1991
          return 58.2389;
        }
        else if ($mjd >= 48622 && $mjd < 48653) { // 1.1.1992
          return 58.3092;
        }
        else if ($mjd >= 48653 && $mjd < 48682) { // 1.2.1992
          return 58.3833;
        }
        else if ($mjd >= 48682 && $mjd < 48713) { // 1.3.1992
          return 58.4537;
        }
        else if ($mjd >= 48713 && $mjd < 48743) { // 1.4.1992
          return 58.5401;
        }
        else if ($mjd >= 48743 && $mjd < 48774) { // 1.5.1992
          return 58.6228;
        }
        else if ($mjd >= 48774 && $mjd < 48804) { // 1.6.1992
          return 58.6917;
        }
        else if ($mjd >= 48804 && $mjd < 48835) { // 1.7.1992
          return 58.7410;
        }
        else if ($mjd >= 48835 && $mjd < 48866) { // 1.8.1992
          return 58.7836;
        }
        else if ($mjd >= 48866 && $mjd < 48896) { // 1.9.1992
          return 58.8406;
        }
        else if ($mjd >= 48896 && $mjd < 48927) { // 1.10.1992
          return 58.8986;
        }
        else if ($mjd >= 48927 && $mjd < 48957) { // 1.11.1992
          return 58.9714;
        }
        else if ($mjd >= 48957 && $mjd < 48988) { // 1.12.1992
          return 59.0438;
        }
        else if ($mjd >= 48988 && $mjd < 49019) { // 1.1.1993
          return 59.1218;
        }
        else if ($mjd >= 49019 && $mjd < 49047) { // 1.2.1993
          return 59.2003;
        }
        else if ($mjd >= 49047 && $mjd < 49078) { // 1.3.1993
          return 59.2747;
        }
        else if ($mjd >= 49078 && $mjd < 49108) { // 1.4.1993
          return 59.3574;
        }
        else if ($mjd >= 49108 && $mjd < 49139) { // 1.5.1993
          return 59.4434;
        }
        else if ($mjd >= 49139 && $mjd < 49169) { // 1.6.1993
          return 59.5242;
        }
        else if ($mjd >= 49169 && $mjd < 49200) { // 1.7.1993
          return 59.5850;
        }
        else if ($mjd >= 49200 && $mjd < 49231) { // 1.8.1993
          return 59.6343;
        }
        else if ($mjd >= 49231 && $mjd < 49261) { // 1.9.1993
          return 59.6928;
        }
        else if ($mjd >= 49261 && $mjd < 49292) { // 1.10.1993
          return 59.7588;
        }
        else if ($mjd >= 49292 && $mjd < 49322) { // 1.11.1993
          return 59.8386;
        }
        else if ($mjd >= 49322 && $mjd < 49353) { // 1.12.1993
          return 59.9111;
        }
        else if ($mjd >= 49353 && $mjd < 49384) { // 1.1.1994
          return 59.9845;
        }
        else if ($mjd >= 49384 && $mjd < 49412) { // 1.2.1994
          return 60.0564;
        }
        else if ($mjd >= 49412 && $mjd < 49443) { // 1.3.1994
          return 60.1231;
        }
        else if ($mjd >= 49443 && $mjd < 49473) { // 1.4.1994
          return 60.2042;
        }
        else if ($mjd >= 49473 && $mjd < 49504) { // 1.5.1994
          return 60.2804;
        }
        else if ($mjd >= 49504 && $mjd < 49534) { // 1.6.1994
          return 60.3530;
        }
        else if ($mjd >= 49534 && $mjd < 49565) { // 1.7.1994
          return 60.4012;
        }
        else if ($mjd >= 49565 && $mjd < 49596) { // 1.8.1994
          return 60.4440;
        }
        else if ($mjd >= 49596 && $mjd < 49626) { // 1.9.1994
          return 60.4900;
        }
        else if ($mjd >= 49626 && $mjd < 49657) { // 1.10.1994
          return 60.5578;
        }
        else if ($mjd >= 49657 && $mjd < 49687) { // 1.11.1994
          return 60.6324;
        }
        else if ($mjd >= 49687 && $mjd < 49718) { // 1.12.1994
          return 60.7059;
        }
        else if ($mjd >= 49718 && $mjd < 49749) { // 1.1.1995
          return 60.7853;
        }
        else if ($mjd >= 49749 && $mjd < 49777) { // 1.2.1995
          return 60.8664;
        }
        else if ($mjd >= 49777 && $mjd < 49808) { // 1.3.1995
          return 60.9387;
        }
        else if ($mjd >= 49808 && $mjd < 49838) { // 1.4.1995
          return 61.0277;
        }
        else if ($mjd >= 49838 && $mjd < 49869) { // 1.5.1995
          return 61.1103;
        }
        else if ($mjd >= 49869 && $mjd < 49899) { // 1.6.1995
          return 61.1870;
        }
        else if ($mjd >= 49899 && $mjd < 49930) { // 1.7.1995
          return 61.2454;
        }
        else if ($mjd >= 49930 && $mjd < 49961) { // 1.8.1995
          return 61.2881;
        }
        else if ($mjd >= 49961 && $mjd < 49991) { // 1.9.1995
          return 61.3378;
        }
        else if ($mjd >= 49991 && $mjd < 50022) { // 1.10.1995
          return 61.4036;
        }
        else if ($mjd >= 50022 && $mjd < 50052) { // 1.11.1995
          return 61.4760;
        }
        else if ($mjd >= 50052 && $mjd < 50083) { // 1.12.1995
          return 61.5525;
        }
        else if ($mjd >= 50083 && $mjd < 50114) { // 1.1.1996
          return 61.6287;
        }
        else if ($mjd >= 50114 && $mjd < 50143) { // 1.2.1996
          return 61.6846;
        }
        else if ($mjd >= 50143 && $mjd < 50174) { // 1.3.1996
          return 61.7433;
        }
        else if ($mjd >= 50174 && $mjd < 50204) { // 1.4.1996
          return 61.8132;
        }
        else if ($mjd >= 50204 && $mjd < 50235) { // 1.5.1996
          return 61.8823;
        }
        else if ($mjd >= 50235 && $mjd < 50265) { // 1.6.1996
          return 61.9497;
        }
        else if ($mjd >= 50265 && $mjd < 50296) { // 1.7.1996
          return 61.9969;
        }
        else if ($mjd >= 50296 && $mjd < 50327) { // 1.8.1996
          return 62.0343;
        }
        else if ($mjd >= 50327 && $mjd < 50357) { // 1.9.1996
          return 62.0714;
        }
        else if ($mjd >= 50357 && $mjd < 50388) { // 1.10.1996
          return 62.1202;
        }
        else if ($mjd >= 50388 && $mjd < 50418) { // 1.11.1996
          return 62.1810;
        }
        else if ($mjd >= 50418 && $mjd < 50449) { // 1.12.1996
          return 62.2382;
        }
        else if ($mjd >= 50449 && $mjd < 50480) { // 1.1.1997
          return 62.2950;
        }
        else if ($mjd >= 50480 && $mjd < 50508) { // 1.2.1997
          return 62.3506;
        }
        else if ($mjd >= 50508 && $mjd < 50539) { // 1.3.1997
          return 62.3995;
        }
        else if ($mjd >= 50539 && $mjd < 50569) { // 1.4.1997
          return 62.4754;
        }
        else if ($mjd >= 50569 && $mjd < 50600) { // 1.5.1997
          return 62.5463;
        }
        else if ($mjd >= 50600 && $mjd < 50630) { // 1.6.1997
          return 62.6136;
        }
        else if ($mjd >= 50630 && $mjd < 50661) { // 1.7.1997
          return 62.6571;
        }
        else if ($mjd >= 50661 && $mjd < 50692) { // 1.8.1997
          return 62.6942;
        }
        else if ($mjd >= 50692 && $mjd < 50722) { // 1.9.1997
          return 62.7383;
        }
        else if ($mjd >= 50722 && $mjd < 50753) { // 1.10.1997
          return 62.7926;
        }
        else if ($mjd >= 50753 && $mjd < 50783) { // 1.11.1997
          return 62.8567;
        }
        else if ($mjd >= 50783 && $mjd < 50814) { // 1.12.1997
          return 62.9146;
        }
        else if ($mjd >= 50814 && $mjd < 50845) { // 1.1.1998
          return 62.9659;
        }
        else if ($mjd >= 50845 && $mjd < 50873) { // 1.2.1998
          return 63.0217;
        }
        else if ($mjd >= 50873 && $mjd < 50904) { // 1.3.1998
          return 63.0807;
        }
        else if ($mjd >= 50904 && $mjd < 50934) { // 1.4.1998
          return 63.1462;
        }
        else if ($mjd >= 50934 && $mjd < 50965) { // 1.5.1998
          return 63.2053;
        }
        else if ($mjd >= 50965 && $mjd < 50995) { // 1.6.1998
          return 63.2599;
        }
        else if ($mjd >= 50995 && $mjd < 51026) { // 1.7.1998
          return 63.2844;
        }
        else if ($mjd >= 51026 && $mjd < 51057) { // 1.8.1998
          return 63.2961;
        }
        else if ($mjd >= 51057 && $mjd < 51087) { // 1.9.1998
          return 63.3126;
        }
        else if ($mjd >= 51087 && $mjd < 51118) { // 1.10.1998
          return 63.3422;
        }
        else if ($mjd >= 51118 && $mjd < 51148) { // 1.11.1998
          return 63.3871;
        }
        else if ($mjd >= 51148 && $mjd < 51179) { // 1.12.1998
          return 63.4339;
        }
        else if ($mjd >= 51179 && $mjd < 51210) { // 1.1.1999
          return 63.4673;
        }
        else if ($mjd >= 51210 && $mjd < 51238) { // 1.2.1999
          return 63.4979;
        }
        else if ($mjd >= 51238 && $mjd < 51269) { // 1.3.1999
          return 63.5319;
        }
        else if ($mjd >= 51269 && $mjd < 51299) { // 1.4.1999
          return 63.5679;
        }
        else if ($mjd >= 51299 && $mjd < 51330) { // 1.5.1999
          return 63.6104;
        }
        else if ($mjd >= 51330 && $mjd < 51360) { // 1.6.1999
          return 63.6444;
        }
        else if ($mjd >= 51360 && $mjd < 51391) { // 1.7.1999
          return 63.6642;
        }
        else if ($mjd >= 51391 && $mjd < 51422) { // 1.8.1999
          return 63.6739;
        }
        else if ($mjd >= 51422 && $mjd < 51452) { // 1.9.1999
          return 63.6926;
        }
        else if ($mjd >= 51452 && $mjd < 51483) { // 1.10.1999
          return 63.7147;
        }
        else if ($mjd >= 51483 && $mjd < 51513) { // 1.11.1999
          return 63.7518;
        }
        else if ($mjd >= 51513 && $mjd < 51544) { // 1.12.1999
          return 63.7927;
        }
        else if ($mjd >= 51544 && $mjd < 51575) { // 1.1.2000
          return 63.8285;
        }
        else if ($mjd >= 51575 && $mjd < 51604) { // 1.2.2000
          return 63.8557;
        }
        else if ($mjd >= 51604 && $mjd < 51635) { // 1.3.2000
          return 63.8804;
        }
        else if ($mjd >= 51635 && $mjd < 51665) { // 1.4.2000
          return 63.9075;
        }
        else if ($mjd >= 51665 && $mjd < 51696) { // 1.5.2000
          return 63.9393;
        }
        else if ($mjd >= 51696 && $mjd < 51726) { // 1.6.2000
          return 63.9691;
        }
        else if ($mjd >= 51726 && $mjd < 51757) { // 1.7.2000
          return 63.9799;
        }
        else if ($mjd >= 51757 && $mjd < 51788) { // 1.8.2000
          return 63.9833;
        }
        else if ($mjd >= 51788 && $mjd < 51818) { // 1.9.2000
          return 63.9938;
        }
        else if ($mjd >= 51818 && $mjd < 51849) { // 1.10.2000
          return 64.0093;
        }
        else if ($mjd >= 51849 && $mjd < 51879) { // 1.11.2000
          return 64.0400;
        }
        else if ($mjd >= 51879 && $mjd < 51910) { // 1.12.2000
          return 64.0670;
        }
        else if ($mjd >= 51910 && $mjd < 51941) { // 1.1.2001
          return 64.0908;
        }
        else if ($mjd >= 51941 && $mjd < 51969) { // 1.2.2001
          return 64.1068;
        }
        else if ($mjd >= 51969 && $mjd < 52000) { // 1.3.2001
          return 64.1282;
        }
        else if ($mjd >= 52000 && $mjd < 52030) { // 1.4.2001
          return 64.1584;
        }
        else if ($mjd >= 52030 && $mjd < 52061) { // 1.5.2001
          return 64.1833;
        }
        else if ($mjd >= 52061 && $mjd < 52091) { // 1.6.2001
          return 64.2094;
        }
        else if ($mjd >= 52091 && $mjd < 52122) { // 1.7.2001
          return 64.2117;
        }
        else if ($mjd >= 52122 && $mjd < 52153) { // 1.8.2001
          return 64.2073;
        }
        else if ($mjd >= 52153 && $mjd < 52183) { // 1.9.2001
          return 64.2116;
        }
        else if ($mjd >= 52183 && $mjd < 52214) { // 1.10.2001
          return 64.2223;
        }
        else if ($mjd >= 52214 && $mjd < 52244) { // 1.11.2001
          return 64.2500;
        }
        else if ($mjd >= 52244 && $mjd < 52275) { // 1.12.2001
          return 64.2761;
        }
        else if ($mjd >= 52275 && $mjd < 52306) { // 1.1.2002
          return 64.2998;
        }
        else if ($mjd >= 52306 && $mjd < 52334) { // 1.2.2002
          return 64.3192;
        }
        else if ($mjd >= 52334 && $mjd < 52365) { // 1.3.2002
          return 64.3450;
        }
        else if ($mjd >= 52365 && $mjd < 52395) { // 1.4.2002
          return 64.3735;
        }
        else if ($mjd >= 52395 && $mjd < 52426) { // 1.5.2002
          return 64.3943;
        }
        else if ($mjd >= 52426 && $mjd < 52456) { // 1.6.2002
          return 64.4151;
        }
        else if ($mjd >= 52456 && $mjd < 52487) { // 1.7.2002
          return 64.4132;
        }
        else if ($mjd >= 52487 && $mjd < 52518) { // 1.8.2002
          return 64.4118;
        }
        else if ($mjd >= 52518 && $mjd < 52548) { // 1.9.2002
          return 64.4097;
        }
        else if ($mjd >= 52548 && $mjd < 52579) { // 1.10.2002
          return 64.4168;
        }
        else if ($mjd >= 52579 && $mjd < 52609) { // 1.11.2002
          return 64.4329;
        }
        else if ($mjd >= 52609 && $mjd < 52640) { // 1.12.2002
          return 64.4511;
        }
        else if ($mjd >= 52640 && $mjd < 52671) { // 1.1.2003
          return 64.4734;
        }
        else if ($mjd >= 52671 && $mjd < 52699) { // 1.2.2003
          return 64.4893;
        }
        else if ($mjd >= 52699 && $mjd < 52730) { // 1.3.2003
          return 64.5053;
        }
        else if ($mjd >= 52730 && $mjd < 52760) { // 1.4.2003
          return 64.5269;
        }
        else if ($mjd >= 52760 && $mjd < 52791) { // 1.5.2003
          return 64.5471;
        }
        else if ($mjd >= 52791 && $mjd < 52821) { // 1.6.2003
          return 64.5597;
        }
        else if ($mjd >= 52821 && $mjd < 52852) { // 1.7.2003
          return 64.5512;
        }
        else if ($mjd >= 52852 && $mjd < 52883) { // 1.8.2003
          return 64.5371;
        }
        else if ($mjd >= 52883 && $mjd < 52913) { // 1.9.2003
          return 64.5359;
        }
        else if ($mjd >= 52913 && $mjd < 52944) { // 1.10.2003
          return 64.5415;
        }
        else if ($mjd >= 52944 && $mjd < 52974) { // 1.11.2003
          return 64.5544;
        }
        else if ($mjd >= 52974 && $mjd < 53005) { // 1.12.2003
          return 64.5654;
        }
        else if ($mjd >= 53005 && $mjd < 53036) { // 1.1.2004
          return 64.5736;
        }
        else if ($mjd >= 53036 && $mjd < 53065) { // 1.2.2004
          return 64.5891;
        }
        else if ($mjd >= 53065 && $mjd < 53096) { // 1.3.2004
          return 64.6015;
        }
        else if ($mjd >= 53096 && $mjd < 53126) { // 1.4.2004
          return 64.6176;
        }
        else if ($mjd >= 53126 && $mjd < 53157) { // 1.5.2004
          return 64.6374;
        }
        else if ($mjd >= 53157 && $mjd < 53187) { // 1.6.2004
          return 64.6549;
        }
        else if ($mjd >= 53187 && $mjd < 53218) { // 1.7.2004
          return 64.6530;
        }
        else if ($mjd >= 53218 && $mjd < 53249) { // 1.8.2004
          return 64.6379;
        }
        else if ($mjd >= 53249 && $mjd < 53279) { // 1.9.2004
          return 64.6372;
        }
        else if ($mjd >= 53279 && $mjd < 53310) { // 1.10.2004
          return 64.6400;
        }
        else if ($mjd >= 53310 && $mjd < 53340) { // 1.11.2004
          return 64.6543;
        }
        else if ($mjd >= 53340 && $mjd < 53371) { // 1.12.2004
          return 64.6723;
        }
        else if ($mjd >= 53371 && $mjd < 53402) { // 1.1.2005
          return 64.6876;
        }
        else if ($mjd >= 53402 && $mjd < 53430) { // 1.2.2005
          return 64.7052;
        }
        else if ($mjd >= 53430 && $mjd < 53461) { // 1.3.2005
          return 64.7313;
        }
        else if ($mjd >= 53461 && $mjd < 53491) { // 1.4.2005
          return 64.7575;
        }
        else if ($mjd >= 53491 && $mjd < 53522) { // 1.5.2005
          return 64.7811;
        }
        else if ($mjd >= 53522 && $mjd < 53552) { // 1.6.2005
          return 64.8001;
        }
        else if ($mjd >= 53552 && $mjd < 53583) { // 1.7.2005
          return 64.7995;
        }
        else if ($mjd >= 53583 && $mjd < 53614) { // 1.8.2005
          return 64.7876;
        }
        else if ($mjd >= 53614 && $mjd < 53644) { // 1.9.2005
          return 64.7831;
        }
        else if ($mjd >= 53644 && $mjd < 53675) { // 1.10.2005
          return 64.7921;
        }
        else if ($mjd >= 53675 && $mjd < 53705) { // 1.11.2005
          return 64.8096;
        }
        else if ($mjd >= 53705 && $mjd < 53736) { // 1.12.2005
          return 64.8311;
        }
        else if ($mjd >= 53736 && $mjd < 53767) { // 1.1.2006
          return 64.8452;
        }
        else if ($mjd >= 53767 && $mjd < 53795) { // 1.2.2006
          return 64.8597;
        }
        else if ($mjd >= 53795 && $mjd < 53826) { // 1.3.2006
          return 64.8850;
        }
        else if ($mjd >= 53826 && $mjd < 53856) { // 1.4.2006
          return 64.9175;
        }
        else if ($mjd >= 53856 && $mjd < 53887) { // 1.5.2006
          return 64.9480;
        }
        else if ($mjd >= 53887 && $mjd < 53917) { // 1.6.2006
          return 64.9794;
        }
        else if ($mjd >= 53917 && $mjd < 53948) { // 1.7.2006
          return 64.9895;
        }
        else if ($mjd >= 53948 && $mjd < 53979) { // 1.8.2006
          return 65.0028;
        }
        else if ($mjd >= 53979 && $mjd < 54009) { // 1.9.2006
          return 65.0138;
        }
        else if ($mjd >= 54009 && $mjd < 54040) { // 1.10.2006
          return 65.0371;
        }
        else if ($mjd >= 54040 && $mjd < 54070) { // 1.11.2006
          return 65.0773;
        }
        else if ($mjd >= 54070 && $mjd < 54101) { // 1.12.2006
          return 65.1122;
        }
        else if ($mjd >= 54101 && $mjd < 54132) { // 1.1.2007
          return 65.1464;
        }
        else if ($mjd >= 54132 && $mjd < 54160) { // 1.2.2007
          return 65.1833;
        }
        else if ($mjd >= 54160 && $mjd < 54191) { // 1.3.2007
          return 65.2145;
        }
        else if ($mjd >= 54191 && $mjd < 54221) { // 1.4.2007
          return 65.2494;
        }
        else if ($mjd >= 54221 && $mjd < 54252) { // 1.5.2007
          return 65.2921;
        }
        else if ($mjd >= 54252 && $mjd < 54282) { // 1.6.2007
          return 65.3279;
        }
        else if ($mjd >= 54282 && $mjd < 54313) { // 1.7.2007
          return 65.3413;
        }
        else if ($mjd >= 54313 && $mjd < 54344) { // 1.8.2007
          return 65.3452;
        }
        else if ($mjd >= 54344 && $mjd < 54374) { // 1.9.2007
          return 65.3496;
        }
        else if ($mjd >= 54374 && $mjd < 54405) { // 1.10.2007
          return 65.3711;
        }
        else if ($mjd >= 54405 && $mjd < 54435) { // 1.11.2007
          return 65.3972;
        }
        else if ($mjd >= 54435 && $mjd < 54466) { // 1.12.2007
          return 65.4296;
        }
        else if ($mjd >= 54466 && $mjd < 54497) { // 1.1.2008
          return 65.4573;
        }
        else if ($mjd >= 54497 && $mjd < 54526) { // 1.2.2008
          return 65.4868;
        }
        else if ($mjd >= 54526 && $mjd < 54557) { // 1.3.2008
          return 65.5152;
        }
        else if ($mjd >= 54557 && $mjd < 54587) { // 1.4.2008
          return 65.5450;
        }
        else if ($mjd >= 54587 && $mjd < 54618) { // 1.5.2008
          return 65.5781;
        }
        else if ($mjd >= 54618 && $mjd < 54648) { // 1.6.2008
          return 65.6127;
        }
        else if ($mjd >= 54648 && $mjd < 54679) { // 1.7.2008
          return 65.6288;
        }
        else if ($mjd >= 54679 && $mjd < 54710) { // 1.8.2008
          return 65.6370;
        }
        else if ($mjd >= 54710 && $mjd < 54740) { // 1.9.2008
          return 65.6493;
        }
        else if ($mjd >= 54740 && $mjd < 54771) { // 1.10.2008
          return 65.6760;
        }
        else if ($mjd >= 54771 && $mjd < 54801) { // 1.11.2008
          return 65.7097;
        }
        else if ($mjd >= 54801 && $mjd < 54832) { // 1.12.2008
          return 65.7461;
        }
        else if ($mjd >= 54832 && $mjd < 54863) { // 1.1.2009
          return 65.7768;
        }
        else if ($mjd >= 54863 && $mjd < 54891) { // 1.2.2009
          return 65.8025;
        }
        else if ($mjd >= 54891 && $mjd < 54922) { // 1.3.2009
          return 65.8237;
        }
        else if ($mjd >= 54922 && $mjd < 54952) { // 1.4.2009
          return 65.8595;
        }
        else if ($mjd >= 54952 && $mjd < 54983) { // 1.5.2009
          return 65.8973;
        }
        else if ($mjd >= 54983 && $mjd < 55013) { // 1.6.2009
          return 65.9323;
        }
        else if ($mjd >= 55013 && $mjd < 55044) { // 1.7.2009
          return 65.9509;
        }
        else if ($mjd >= 55044 && $mjd < 55075) { // 1.8.2009
          return 65.9534;
        }
        else if ($mjd >= 55075 && $mjd < 55105) { // 1.9.2009
          return 65.9628;
        }
        else if ($mjd >= 55105 && $mjd < 55136) { // 1.10.2009
          return 65.9839;
        }
        else if ($mjd >= 55136 && $mjd < 55166) { // 1.11.2009
          return 66.0147;
        }
        else if ($mjd >= 55166 && $mjd < 55197) { // 1.12.2009
          return 66.0420;
        }
        else if ($mjd >= 55197 && $mjd < 55228) { // 1.1.2010
          return 66.0699;
        }
        else if ($mjd >= 55228 && $mjd < 55256) { // 1.2.2010
          return 66.0961;
        }
        else if ($mjd >= 55256 && $mjd < 55287) { // 1.3.2010
          return 66.1310;
        }
        else if ($mjd >= 55287 && $mjd < 55317) { // 1.4.2010
          return 66.1683;
        }
        else if ($mjd >= 55317 && $mjd < 55348) { // 1.5.2010
          return 66.2072;
        }
        else if ($mjd >= 55348 && $mjd < 55378) { // 1.6.2010
          return 66.2356;
        }
        else if ($mjd >= 55378 && $mjd < 55409) { // 1.7.2010
          return 66.2409;
        }
        else if ($mjd >= 55409 && $mjd < 55440) { // 1.8.2010
          return 66.2335;
        }
        else if ($mjd >= 55440 && $mjd < 55470) { // 1.9.2010
          return 66.2349;
        }
        else if ($mjd >= 55470 && $mjd < 55501) { // 1.10.2010
          return 66.2441;
        }
        else if ($mjd >= 55501 && $mjd < 55531) { // 1.11.2010
          return 66.2751;
        }
        else if ($mjd >= 55531 && $mjd < 55562) { // 1.12.2010
          return 66.3054;
        }
        else if ($mjd >= 55562 && $mjd < 55593) { // 1.1.2011
          return 66.3246;
        }
        else if ($mjd >= 55593 && $mjd < 55621) { // 1.2.2011
          return 66.3406;
        }
        else if ($mjd >= 55621 && $mjd < 55652) { // 1.3.2011
          return 66.3624;
        }
        else if ($mjd >= 55652 && $mjd < 55682) { // 1.4.2011
          return 66.3957;
        }
        else if ($mjd >= 55682 && $mjd < 55713) { // 1.5.2011
          return 66.4289;
        }
        else if ($mjd >= 55713 && $mjd < 55743) { // 1.6.2011
          return 66.4619;
        }
        else if ($mjd >= 55743 && $mjd < 55774) { // 1.7.2011
          return 66.4749;
        }
        else if ($mjd >= 55774 && $mjd < 55805) { // 1.8.2011
          return 66.4751;
        }
        else if ($mjd >= 55805 && $mjd < 55835) { // 1.9.2011
          return 66.4829;
        }
        else if ($mjd >= 55835 && $mjd < 55866) { // 1.10.2011
          return 66.5056;
        }
        else if ($mjd >= 55866 && $mjd < 55896) { // 1.11.2011
          return 66.5383;
        }
        else if ($mjd >= 55896 && $mjd < 55927) { // 1.12.2011
          return 66.5706;
        }
        else if ($mjd >= 55927 && $mjd < 55958) { // 1.1.2012
          return 66.6030;
        }
        else if ($mjd >= 55958 && $mjd < 55987) { // 1.2.2012
          return 66.6340;
        }
        else if ($mjd >= 55987 && $mjd < 56018) { // 1.3.2012
          return 66.6569;
        }
        else if ($mjd >= 56018 && $mjd < 56048) { // 1.4.2012
          return 66.6925;
        }
        else if ($mjd >= 56048 && $mjd < 56079) { // 1.5.2012
          return 66.7289;
        }
        else if ($mjd >= 56079 && $mjd < 56109) { // 1.6.2012
          return 66.7579;
        }
        else if ($mjd >= 56109 && $mjd < 56140) { // 1.7.2012
          return 66.7708;
        }
        else if ($mjd >= 56140 && $mjd < 56171) { // 1.8.2012
          return 66.7740;
        }
        else if ($mjd >= 56171 && $mjd < 56201) { // 1.9.2012
          return 66.7846;
        }
        else if ($mjd >= 56201 && $mjd < 56232) { // 1.10.2012
          return 66.8103;
        }
        else if ($mjd >= 56232 && $mjd < 56262) { // 1.11.2012
          return 66.8400;
        }
        else if ($mjd >= 56262 && $mjd < 56293) { // 1.12.2012
          return 66.8779;
        }
        else if ($mjd >= 56293 && $mjd < 56324) { // 1.1.2013
          return 66.9069;
        }
        else if ($mjd >= 56324 && $mjd < 56352) { // 1.2.2013
          return 66.9443;
        }
        else if ($mjd >= 56352 && $mjd < 56383) { // 1.3.2013
          return 66.9763;
        }
        else if ($mjd >= 56383 && $mjd < 56413) { // 1.4.2013
          return 67.0258;
        }
        else if ($mjd >= 56413 && $mjd < 56444) { // 1.5.2013
          return 67.0716;
        }
        else if ($mjd >= 56444 && $mjd < 56474) { // 1.6.2013
          return 67.1100;
        }
        else if ($mjd >= 56474 && $mjd < 56505) { // 1.7.2013
          return 67.1266;
        }
        else if ($mjd >= 56505 && $mjd < 56536) { // 1.8.2013
          return 67.1331;
        }
        else if ($mjd >= 56536 && $mjd < 56566) { // 1.9.2013
          return 67.1458;
        }
        else if ($mjd >= 56566 && $mjd < 56597) { // 1.10.2013
          return 67.1717;
        }
        else if ($mjd >= 56597 && $mjd < 56627) { // 1.11.2013
          return 67.2091;
        }
        else if ($mjd >= 56627 && $mjd < 56658) { // 1.12.2013
          return 67.2460;
        }
        else if ($mjd >= 56658 && $mjd < 56689) { // 1.1.2014
          return 67.2810;
        }
        else if ($mjd >= 56689 && $mjd < 56717) { // 1.2.2014
          return 67.3136;
        }
        else if ($mjd >= 56717 && $mjd < 56748) { // 1.3.2014
          return 67.3457;
        }
        else if ($mjd >= 56748 && $mjd < 56778) { // 1.4.2014
          return 67.3890;
        }
        else if ($mjd >= 56778 && $mjd < 56809) { // 1.5.2014
          return 67.4318;
        }
        else if ($mjd >= 56809 && $mjd < 56839) { // 1.6.2014
          return 67.4666;
        }
        else if ($mjd >= 56839 && $mjd < 56870) { // 1.7.2014
          return 67.4858;
        }
        else if ($mjd >= 56870 && $mjd < 56901) { // 1.8.2014
          return 67.4989;
        }
        else if ($mjd >= 56901 && $mjd < 56931) { // 1.9.2014
          return 67.5111;
        }
        else if ($mjd >= 56931 && $mjd < 56962) { // 1.10.2014
          return 67.5353;
        }
        else if ($mjd >= 56962 && $mjd < 56992) { // 1.11.2014
          return 67.5711;
        }
        else if ($mjd >= 56992 && $mjd < 57023) { // 1.12.2014
          return 67.6070;
        }
        else if ($mjd >= 57023 && $mjd < 57054) { // 1.1.2015
          return 67.6439;
        }
        else if ($mjd >= 57054 && $mjd < 57082) { // 1.2.2015
          return 67.6765;
        }
        else if ($mjd >= 57082 && $mjd < 57113) { // 1.3.2015
          return 67.7117;
        }
        else if ($mjd >= 57113 && $mjd < 57143) { // 1.4.2015
          return 67.7591;
        }
        else if ($mjd >= 57143 && $mjd < 57174) { // 1.5.2015
          return 67.8012;
        }
        else if ($mjd >= 57174 && $mjd < 57204) { // 1.6.2015
          return 67.8402;
        }
        else if ($mjd >= 57204 && $mjd < 57235) { // 1.7.2015
          return 67.8606;
        }
        else if ($mjd >= 57235 && $mjd < 57266) { // 1.8.2015
          return 67.8822;
        }
        else if ($mjd >= 57266 && $mjd < 57296) { // 1.9.2015
          return 67.9120;
        }
        else if ($mjd >= 57296 && $mjd < 57327) { // 1.10.2015
          return 67.9546;
        }
        else if ($mjd >= 57327 && $mjd < 57357) { // 1.11.2015
          return 68.0055;
        }
        else if ($mjd >= 57357 && $mjd < 57388) { // 1.12.2015
          return 68.0514;
        }
        else if ($mjd >= 57388 && $mjd < 57419) { // 1.1.2016
          return 68.1024;
        }
        else if ($mjd >= 57419 && $mjd < 57448) { // 1.2.2016
          return 68.1577;
        }
        else if ($mjd >= 57448 && $mjd < 57479) { // 1.3.2016
          return 68.2044;
        }
        else if ($mjd >= 57479 && $mjd < 57509) { // 1.4.2016
          return 68.2665;
        }
        else if ($mjd >= 57509 && $mjd < 57540) { // 1.5.2016
          return 68.3188;
        }
        else if ($mjd >= 57540 && $mjd < 57570) { // 1.6.2016
          return 68.3704;
        }
        else if ($mjd >= 57570 && $mjd < 57601) { // 1.7.2016
          return 68.3964;
        }
        else if ($mjd >= 57601 && $mjd < 57632) { // 1.8.2016
          return 68.4094;
        }
        else if ($mjd >= 57632 && $mjd < 57662) { // 1.9.2016
          return 68.4305;
        }
        else if ($mjd >= 57662 && $mjd < 57693) { // 1.10.2016
          return 68.4630;
        }
        else if ($mjd >= 57693 && $mjd < 57723) { // 1.11.2016
          return 68.5078;
        }
        else if ($mjd >= 57723 && $mjd < 57754) { // 1.12.2016
          return 68.5537;
        }
        else if ($mjd >= 57754 && $mjd < 57785) { // 1.1.2017
          return 68.5927;
        }
        else if ($mjd >= 57785 && $mjd < 57813) { // 1.2.2017
          return 68.6298;
        }
        else if ($mjd >= 57813 && $mjd < 57844) { // 1.3.2017
          return 68.6671;
        }
        else if ($mjd >= 57844 && $mjd < 57874) { // 1.4.2017
          return 68.7135;
        }
        else if ($mjd >= 57874 && $mjd < 57905) { // 1.5.2017
          return 68.7623;
        }
        else if ($mjd >= 57905 && $mjd < 57935) { // 1.6.2017
          return 68.8033;
        }
        else if ($mjd >= 57935 && $mjd < 57966) { // 1.7.2017
          return 68.8245;
        }
        else if ($mjd >= 57966 && $mjd < 57997) { // 1.8.2017
          return 68.8373;
        }
        else if ($mjd >= 57997 && $mjd < 58027) { // 1.9.2017
          return 68.8477;
        }
        else if ($mjd >= 58027 && $mjd < 58058) { // 1.10.2017
          return 68.8689;
        }
        else if ($mjd >= 58058 && $mjd < 58088) { // 1.11.2017
          return 68.9006;
        }
        else if ($mjd >= 58088 && $mjd < 58119) { // 1.12.2017
          return 68.9355;
        }
        else if ($mjd >= 58119 && $mjd < 58150) { // 1.1.2018
          return 68.9676;
        }
        else if ($mjd >= 58150 && $mjd < 58178) { // 1.2.2018
          return 68.9875;
        }
        else if ($mjd >= 58178 && $mjd < 58209) { // 1.3.2018
          return 69.0176;
        }
        else if ($mjd >= 58209 && $mjd < 58239) { // 1.4.2018
          return 69.0499;
        }
        else if ($mjd >= 58239 && $mjd < 58270) { // 1.5.2018
          return 69.0823;
        }
        else if ($mjd >= 58270 && $mjd < 58300) { // 1.6.2018
          return 69.1070;
        }
        else if ($mjd >= 58300 && $mjd < 58331) { // 1.7.2018
          return 69.1134;
        }
        else if ($mjd >= 58331 && $mjd < 58362) { // 1.8.2018
          return 69.1142;
        }
        else if ($mjd >= 58362 && $mjd < 58392) { // 1.9.2018
          return 69.1207;
        }
        else if ($mjd >= 58392 && $mjd < 58423) { // 1.10.2018
          return 69.1356;
        }
        else if ($mjd >= 58423 && $mjd < 58453) { // 1.11.2018
          return 69.1646;
        }
        else if ($mjd >= 58453 && $mjd < 58484) { // 1.12.2018
          return 69.1964;
        }
        else if ($mjd >= 58484 && $mjd < 58515) { // 1.1.2019
          return 69.2202;
        }
        else if ($mjd >= 58515 && $mjd < 58543) { // 1.2.2019
          return 69.2452;
        }
        else if ($mjd >= 58543 && $mjd < 58574) { // 1.3.2019
          return 69.2733;
        }
        else if ($mjd >= 58574 && $mjd < 58604) { // 1.4.2019
          return 69.3032;
        }
        else if ($mjd >= 58604 && $mjd < 58635) { // 1.5.2019
          return 69.3326;
        }
        else if ($mjd >= 58635 && $mjd < 58665) { // 1.6.2019
          return 69.3541;
        }
        else if ($mjd >= 58665 && $mjd < 58696) { // 1.7.2019
          return 69.3582;
        }
        else if ($mjd >= 58696 && $mjd < 58727) { // 1.8.2019
          return 69.3442;
        }
        else if ($mjd >= 58727 && $mjd < 58757) { // 1.9.2019
          return 69.3376;
        }
        else if ($mjd >= 58757 && $mjd < 58788) { // 1.10.2019
          return 69.3377;
        }
        else if ($mjd >= 58788 && $mjd < 58818) { // 1.11.2019
          return 69.3432;
        }
        else if ($mjd >= 58818 && $mjd < 58849) { // 1.12.2019
          return 69.3540;
        }
        else if ($mjd >= 58849 && $mjd < 58880) { // 1.1.2020
          return 69.3612;
        }
        else if ($mjd >= 58880 && $mjd < 58909) { // 1.2.2020
          return 69.3752;
        }
        else if ($mjd >= 58909 && $mjd < 58940) { // 1.3.2020
          return 69.3890;
        }
        else if ($mjd >= 58940 && $mjd < 58970) { // 1.4.2020
          return 69.4092;
        }
        else if ($mjd >= 58970 && $mjd < 59001) { // 1.5.2020
          return 69.4265;
        }
        else if ($mjd >= 59001 && $mjd < 59031) { // 1.6.2020
          return 69.4386;
        }
        else if ($mjd >= 59031 && $mjd < 59062) { // 1.7.2020
          return 69.4241;
        }
        else if ($mjd >= 59062 && $mjd < 59093) { // 1.8.2020
          return 69.3921;
        }
        else if ($mjd >= 59093 && $mjd < 59123) { // 1.9.2020
          return 69.3693;
        }
        else if ($mjd >= 59123 && $mjd < 59154) { // 1.10.2020
          return 69.3575;
        }
        else if ($mjd >= 59154 && $mjd < 59184) { // 1.11.2020
          return 69.3593;
        }
        else if ($mjd >= 59184 && $mjd < 59215) { // 1.12.2020
          return 69.3630;
        }
        else if ($mjd >= 59215 && $mjd < 59246) { // 1.1.2021
          return 69.3594;
        }
        else if ($mjd >= 59246 && $mjd < 59274) { // 1.2.2021
          return 69.3510;
        }
        else if ($mjd >= 59274 && $mjd < 59305) { // 1.3.2021
          return 69.3538;
        }
        else if ($mjd >= 59305 && $mjd < 59335) { // 1.4.2021
          return 69.3582;
        }
        else if ($mjd >= 59335 && $mjd < 59366) { // 1.5.2021
          return 69.3673;
        }
        else if ($mjd >= 59366 && $mjd < 59396) { // 1.6.2021
          return 69.3679;
        }
        else if ($mjd >= 59396 && $mjd < 59427) { // 1.7.2021
          return 69.3514;
        }
        else if ($mjd >= 59427 && $mjd < 59458) { // 1.8.2021
          return 69.3273;
        }
        else if ($mjd >= 59458 && $mjd < 59488) { // 1.9.2021
          return 69.3033;
        }
        else if ($mjd >= 59488 && $mjd < 59519) { // 1.10.2021
          return 69.2892;
        }
        else if ($mjd >= 59519 && $mjd < 59549) { // 1.11.2021
          return 69.2881;
        }
        else if ($mjd >= 59549 && $mjd < 59580) { // 1.12.2021
          return 69.2908;
        }
        else if ($mjd >= 59580 && $mjd < 59611) { // 1.1.2022
          return 69.2945;
        }
        else if ($mjd >= 59611 && $mjd < 59639) { // 1.2.2022
          return 69.2914;
        }
        else if ($mjd >= 59639 && $mjd < 59670) { // 1.3.2022
          return 69.2861;
        }
        else if ($mjd >= 59670 && $mjd < 59700) { // 1.4.2022
          return 69.2835;
        }
        else if ($mjd >= 59700 && $mjd < 59731) { // 1.5.2022
          return 69.2816;
        }
        else if ($mjd >= 59731 && $mjd < 59761) { // 1.6.2022
          return 69.2799;
        }
        else if ($mjd >= 59761 && $mjd < 59792) { // 1.7.2022
          return 69.2527;
        }
        else if ($mjd >= 59792 && $mjd < 59823) { // 1.8.2022
          return 69.2213;
        }
        else if ($mjd >= 59823 && $mjd < 59853) { // 1.9.2022
          return 69.1975;
        }
        else if ($mjd >= 59853 && $mjd < 59884) { // 1.10.2022
          return 69.1891;
        }
        else if ($mjd >= 59884 && $mjd < 59914) { // 1.11.2022
          return 69.1942;
        }
        else if ($mjd >= 59914 && $mjd < 59945) { // 1.12.2022
          return 69.2036;
        }
        else if ($mjd >= 59945 && $mjd < 59976) { // 1.1.2023
          return 69.2039;
        }
        else if ($mjd >= 59976 && $mjd < 60004) { // 1.2.2023
          return 69.1986;
        }
        else if ($mjd >= 60004 && $mjd < 60035) { // 1.3.2023
          return 69.1993;
        }
        else if ($mjd >= 60035 && $mjd < 60065) { // 1.4.2023
          return 69.2084;
        }
        else if ($mjd >= 60065 && $mjd < 60096) { // 1.5.2023
          return 69.2183;
        }
        else if ($mjd >= 60096 && $mjd < 60126) { // 1.6.2023
          return 69.2300;
        }
        else if ($mjd >= 60126 && $mjd < 60157) { // 1.7.2023
          return 69.2201;
        }
        else if ($mjd >= 60157 && $mjd < 60188) { // 1.8.2023
          return 69.1988;
        }
        else if ($mjd >= 60188 && $mjd < 60218) { // 1.9.2023
          return 69.1814;
        }
        else if ($mjd >= 60218 && $mjd < 60249) { // 1.10.2023
          return 69.1723;
        }
        else if ($mjd >= 60249 && $mjd < 60279) { // 1.11.2023
          return 69.1727;
        }
        else if ($mjd >= 60279 && $mjd < 60310) { // 1.12.2023
          return 69.1724;
        }
        else if ($mjd >= 60310 && $mjd < 60341) { // 1.1.2024
          return 69.1752;
        }
        else if ($mjd >= 60341 && $mjd < 60370) { // 1.2.2024
          return 69.1797;
        }
        else if ($mjd >= 60370 && $mjd < 60401) { // 1.3.2024
          return 69.1874;
        }
        else if ($mjd >= 60401 && $mjd < 60431) { // 1.4.2024
          return 69.1983;
        }
        else if ($mjd >= 60431 && $mjd < 60462) { // 1.5.2024
          return 69.2018;
        }
        else if ($mjd >= 60462 && $mjd < 60492) { // 1.6.2024
          return 69.2044;
        }
        else if ($mjd >= 60492 && $mjd < 60523) { // 1.7.2024
          return 69.1879;
        }
        else if ($mjd >= 60523 && $mjd < 60554) { // 1.8.2024
          return 69.1588;
        }
        else if ($mjd >= 60554 && $mjd < 60584) { // 1.9.2024
          return 69.1322;
        }
        else if ($mjd >= 60584 && $mjd < 60615) { // 1.10.2024
          return 69.1250;
        }
        else if ($mjd >= 60615 && $mjd < 60645) { // 1.11.2024
          return 69.1304;
        }
        else if ($mjd >= 60645 && $mjd < 60676) { // 1.12.2024
          return 69.1345;
        }
        else if ($mjd >= 60676 && $mjd < 60707) { // 1.1.2025
          return 69.1377;
        }
        else if ($mjd >= 60707 && $mjd < 60735) { // 1.2.2025
          return 69.1366;
        }
        else if ($mjd >= 60735 && $mjd < 60766) { // 1.3.2025
          return 69.1384;
        }
        else if ($mjd >= 60766 && $mjd < 60796) { // 1.4.2025
          return 69.1471;
        }
        else if ($mjd >= 60796 && $mjd < 60827) { // 1.5.2025
          return 69.1542;
        }
        else if ($mjd >= 60827 && $mjd < 60857) { // 1.6.2025
          return 69.1550;
        }
        else if ($mjd >= 60857 && $mjd < 60888) { // 1.7.2025
          return 69.1406;
        }
        else if ($mjd >= 60888 && $mjd < 60919) { // 1.8.2025
          return 69.1219;
        }
        else if ($mjd >= 60919 && $mjd < 60949) { // 1.9.2025
          return 69.0994;
        }
        else if ($mjd >= 60949 && $mjd < 60980) { // 1.10.2025
          return 69.0909;
        }
        else if ($mjd >= 60980 && $mjd < 61010) { // 1.11.2025
          return 69.0909;
        }
        else if ($mjd >= 61010 && $mjd < 61041) { // 1.12.2025
          return 69.1042;
        }
        else if ($mjd >= 61041 && $mjd < 61072) { // 1.1.2026
          return 69.1099;
        }
        else if ($mjd >= 61072 && $mjd < 61100) { // 1.2.2026
          return 69.1133;
        }
        else if ($mjd >= 61100 && $mjd < 61131) { // 1.3.2026
          return 69.1168;
        }
        else if ($mjd >= 61131 && $mjd < 61161) { // 1.4.2026
          return 69.1330;
        }
        else if ($mjd >= 61161 && $mjd < 61192) { // 1.5.2026
          return 69.1511;
        }
        else if ($mjd >= 61192 && $mjd < 61222) { // 1.6.2026
          return 69.1662;
        }
        else if ($mjd >= 61222 && $mjd < 61253) { // 1.7.2026
          return 69.1695;
        }
        else if ($mjd >= 61253 && $mjd < 61284) { // 1.8.2026
          return 69.1713;
        }
        else if ($mjd >= 61284 && $mjd < 61314) { // 1.9.2026
          return 69.1816;
        }


        return null;
    }

    public static function getLowerInclusiveBound(): ?float
    {
        return 41714;
    }

    public static function getUpperBound(): ?float
    {
        return 61314;
    }

    public static function getSource(): DeltaTLookupSource
    {
        return DeltaTLookupSource::USNOMeasured;
    }
}
