<?php

namespace PatrickFischer\DeltaT;

use PatrickFischer\DeltaT\Contracts\DeltaTProvider;

/**
 * DeltaTUSNOHistoric
 * 
 * Lookup deltaT by Modified Julian Date
 * Generated: 2027-01-02T08:02:37+00:00
 * File hash: https://maia.usno.navy.mil/ser7/historic_deltat.data: b14cda66bfa2ebb4da3f732cb98739c7833ee28d

 */
class DeltaTUSNOHistoric implements DeltaTProvider
{
    /**
     * @param float $mjd expressed as Modified Julian Date
     * @return ?float Result including delta T in seconds or null if outside range
     */
    public static function lookup(float $mjd): ?float
    {
        if ($mjd >= -73733 && $mjd < -73550.5) { // 1657
          return 44;
        }
        else if ($mjd >= -73550.5 && $mjd < -73368) { // 1657.5
          return 43;
        }
        else if ($mjd >= -73368 && $mjd < -73185.5) { // 1658
          return 43;
        }
        else if ($mjd >= -73185.5 && $mjd < -73003) { // 1658.5
          return 41;
        }
        else if ($mjd >= -73003 && $mjd < -72820.5) { // 1659
          return 40;
        }
        else if ($mjd >= -72820.5 && $mjd < -72638) { // 1659.5
          return 39;
        }
        else if ($mjd >= -72638 && $mjd < -72455.5) { // 1660
          return 38;
        }
        else if ($mjd >= -72455.5 && $mjd < -72272) { // 1660.5
          return 37;
        }
        else if ($mjd >= -72272 && $mjd < -72089.5) { // 1661
          return 37;
        }
        else if ($mjd >= -72089.5 && $mjd < -71907) { // 1661.5
          return 36;
        }
        else if ($mjd >= -71907 && $mjd < -71724.5) { // 1662
          return 36;
        }
        else if ($mjd >= -71724.5 && $mjd < -71542) { // 1662.5
          return 36;
        }
        else if ($mjd >= -71542 && $mjd < -71359.5) { // 1663
          return 37;
        }
        else if ($mjd >= -71359.5 && $mjd < -71177) { // 1663.5
          return 37;
        }
        else if ($mjd >= -71177 && $mjd < -70994.5) { // 1664
          return 38;
        }
        else if ($mjd >= -70994.5 && $mjd < -70811) { // 1664.5
          return 37;
        }
        else if ($mjd >= -70811 && $mjd < -70628.5) { // 1665
          return 36;
        }
        else if ($mjd >= -70628.5 && $mjd < -70446) { // 1665.5
          return 36;
        }
        else if ($mjd >= -70446 && $mjd < -70263.5) { // 1666
          return 35;
        }
        else if ($mjd >= -70263.5 && $mjd < -70081) { // 1666.5
          return 35;
        }
        else if ($mjd >= -70081 && $mjd < -69898.5) { // 1667
          return 34;
        }
        else if ($mjd >= -69898.5 && $mjd < -69716) { // 1667.5
          return 33;
        }
        else if ($mjd >= -69716 && $mjd < -69533.5) { // 1668
          return 33;
        }
        else if ($mjd >= -69533.5 && $mjd < -69350) { // 1668.5
          return 32;
        }
        else if ($mjd >= -69350 && $mjd < -69167.5) { // 1669
          return 32;
        }
        else if ($mjd >= -69167.5 && $mjd < -68985) { // 1669.5
          return 31;
        }
        else if ($mjd >= -68985 && $mjd < -68802.5) { // 1670
          return 31;
        }
        else if ($mjd >= -68802.5 && $mjd < -68620) { // 1670.5
          return 30;
        }
        else if ($mjd >= -68620 && $mjd < -68437.5) { // 1671
          return 30;
        }
        else if ($mjd >= -68437.5 && $mjd < -68255) { // 1671.5
          return 29;
        }
        else if ($mjd >= -68255 && $mjd < -68072.5) { // 1672
          return 29;
        }
        else if ($mjd >= -68072.5 && $mjd < -67889) { // 1672.5
          return 29;
        }
        else if ($mjd >= -67889 && $mjd < -67706.5) { // 1673
          return 29;
        }
        else if ($mjd >= -67706.5 && $mjd < -67524) { // 1673.5
          return 29;
        }
        else if ($mjd >= -67524 && $mjd < -67341.5) { // 1674
          return 28;
        }
        else if ($mjd >= -67341.5 && $mjd < -67159) { // 1674.5
          return 28;
        }
        else if ($mjd >= -67159 && $mjd < -66976.5) { // 1675
          return 27;
        }
        else if ($mjd >= -66976.5 && $mjd < -66794) { // 1675.5
          return 27;
        }
        else if ($mjd >= -66794 && $mjd < -66611.5) { // 1676
          return 26;
        }
        else if ($mjd >= -66611.5 && $mjd < -66428) { // 1676.5
          return 26;
        }
        else if ($mjd >= -66428 && $mjd < -66245.5) { // 1677
          return 25;
        }
        else if ($mjd >= -66245.5 && $mjd < -66063) { // 1677.5
          return 25;
        }
        else if ($mjd >= -66063 && $mjd < -65880.5) { // 1678
          return 25;
        }
        else if ($mjd >= -65880.5 && $mjd < -65698) { // 1678.5
          return 26;
        }
        else if ($mjd >= -65698 && $mjd < -65515.5) { // 1679
          return 26;
        }
        else if ($mjd >= -65515.5 && $mjd < -65333) { // 1679.5
          return 26;
        }
        else if ($mjd >= -65333 && $mjd < -65150.5) { // 1680
          return 26;
        }
        else if ($mjd >= -65150.5 && $mjd < -64967) { // 1680.5
          return 25;
        }
        else if ($mjd >= -64967 && $mjd < -64784.5) { // 1681
          return 25;
        }
        else if ($mjd >= -64784.5 && $mjd < -64602) { // 1681.5
          return 25;
        }
        else if ($mjd >= -64602 && $mjd < -64419.5) { // 1682
          return 24;
        }
        else if ($mjd >= -64419.5 && $mjd < -64237) { // 1682.5
          return 24;
        }
        else if ($mjd >= -64237 && $mjd < -64054.5) { // 1683
          return 24;
        }
        else if ($mjd >= -64054.5 && $mjd < -63872) { // 1683.5
          return 24;
        }
        else if ($mjd >= -63872 && $mjd < -63689.5) { // 1684
          return 24;
        }
        else if ($mjd >= -63689.5 && $mjd < -63506) { // 1684.5
          return 24;
        }
        else if ($mjd >= -63506 && $mjd < -63323.5) { // 1685
          return 24;
        }
        else if ($mjd >= -63323.5 && $mjd < -63141) { // 1685.5
          return 24;
        }
        else if ($mjd >= -63141 && $mjd < -62958.5) { // 1686
          return 24;
        }
        else if ($mjd >= -62958.5 && $mjd < -62776) { // 1686.5
          return 24;
        }
        else if ($mjd >= -62776 && $mjd < -62593.5) { // 1687
          return 23;
        }
        else if ($mjd >= -62593.5 && $mjd < -62411) { // 1687.5
          return 23;
        }
        else if ($mjd >= -62411 && $mjd < -62228.5) { // 1688
          return 23;
        }
        else if ($mjd >= -62228.5 && $mjd < -62045) { // 1688.5
          return 23;
        }
        else if ($mjd >= -62045 && $mjd < -61862.5) { // 1689
          return 22;
        }
        else if ($mjd >= -61862.5 && $mjd < -61680) { // 1689.5
          return 22;
        }
        else if ($mjd >= -61680 && $mjd < -61497.5) { // 1690
          return 22;
        }
        else if ($mjd >= -61497.5 && $mjd < -61315) { // 1690.5
          return 22;
        }
        else if ($mjd >= -61315 && $mjd < -61132.5) { // 1691
          return 22;
        }
        else if ($mjd >= -61132.5 && $mjd < -60950) { // 1691.5
          return 21;
        }
        else if ($mjd >= -60950 && $mjd < -60767.5) { // 1692
          return 21;
        }
        else if ($mjd >= -60767.5 && $mjd < -60584) { // 1692.5
          return 21;
        }
        else if ($mjd >= -60584 && $mjd < -60401.5) { // 1693
          return 21;
        }
        else if ($mjd >= -60401.5 && $mjd < -60219) { // 1693.5
          return 21;
        }
        else if ($mjd >= -60219 && $mjd < -60036.5) { // 1694
          return 21;
        }
        else if ($mjd >= -60036.5 && $mjd < -59854) { // 1694.5
          return 21;
        }
        else if ($mjd >= -59854 && $mjd < -59671.5) { // 1695
          return 21;
        }
        else if ($mjd >= -59671.5 && $mjd < -59489) { // 1695.5
          return 20;
        }
        else if ($mjd >= -59489 && $mjd < -59306.5) { // 1696
          return 20;
        }
        else if ($mjd >= -59306.5 && $mjd < -59123) { // 1696.5
          return 20;
        }
        else if ($mjd >= -59123 && $mjd < -58940.5) { // 1697
          return 20;
        }
        else if ($mjd >= -58940.5 && $mjd < -58758) { // 1697.5
          return 20;
        }
        else if ($mjd >= -58758 && $mjd < -58575.5) { // 1698
          return 20;
        }
        else if ($mjd >= -58575.5 && $mjd < -58393) { // 1698.5
          return 20;
        }
        else if ($mjd >= -58393 && $mjd < -58210.5) { // 1699
          return 20;
        }
        else if ($mjd >= -58210.5 && $mjd < -58028) { // 1699.5
          return 20;
        }
        else if ($mjd >= -58028 && $mjd < -57845.5) { // 1700
          return 21;
        }
        else if ($mjd >= -57845.5 && $mjd < -57663) { // 1700.5
          return 21;
        }
        else if ($mjd >= -57663 && $mjd < -57480.5) { // 1701
          return 21;
        }
        else if ($mjd >= -57480.5 && $mjd < -57298) { // 1701.5
          return 20;
        }
        else if ($mjd >= -57298 && $mjd < -57115.5) { // 1702
          return 20;
        }
        else if ($mjd >= -57115.5 && $mjd < -56933) { // 1702.5
          return 20;
        }
        else if ($mjd >= -56933 && $mjd < -56750.5) { // 1703
          return 20;
        }
        else if ($mjd >= -56750.5 && $mjd < -56568) { // 1703.5
          return 20;
        }
        else if ($mjd >= -56568 && $mjd < -56385.5) { // 1704
          return 19;
        }
        else if ($mjd >= -56385.5 && $mjd < -56202) { // 1704.5
          return 19;
        }
        else if ($mjd >= -56202 && $mjd < -56019.5) { // 1705
          return 19;
        }
        else if ($mjd >= -56019.5 && $mjd < -55837) { // 1705.5
          return 19;
        }
        else if ($mjd >= -55837 && $mjd < -55654.5) { // 1706
          return 19;
        }
        else if ($mjd >= -55654.5 && $mjd < -55472) { // 1706.5
          return 20;
        }
        else if ($mjd >= -55472 && $mjd < -55289.5) { // 1707
          return 20;
        }
        else if ($mjd >= -55289.5 && $mjd < -55107) { // 1707.5
          return 20;
        }
        else if ($mjd >= -55107 && $mjd < -54924.5) { // 1708
          return 20;
        }
        else if ($mjd >= -54924.5 && $mjd < -54741) { // 1708.5
          return 19;
        }
        else if ($mjd >= -54741 && $mjd < -54558.5) { // 1709
          return 20;
        }
        else if ($mjd >= -54558.5 && $mjd < -54376) { // 1709.5
          return 20;
        }
        else if ($mjd >= -54376 && $mjd < -54193.5) { // 1710
          return 20;
        }
        else if ($mjd >= -54193.5 && $mjd < -54011) { // 1710.5
          return 20;
        }
        else if ($mjd >= -54011 && $mjd < -53828.5) { // 1711
          return 20;
        }
        else if ($mjd >= -53828.5 && $mjd < -53646) { // 1711.5
          return 20;
        }
        else if ($mjd >= -53646 && $mjd < -53463.5) { // 1712
          return 21;
        }
        else if ($mjd >= -53463.5 && $mjd < -53280) { // 1712.5
          return 21;
        }
        else if ($mjd >= -53280 && $mjd < -53097.5) { // 1713
          return 21;
        }
        else if ($mjd >= -53097.5 && $mjd < -52915) { // 1713.5
          return 21;
        }
        else if ($mjd >= -52915 && $mjd < -52732.5) { // 1714
          return 21;
        }
        else if ($mjd >= -52732.5 && $mjd < -52550) { // 1714.5
          return 21;
        }
        else if ($mjd >= -52550 && $mjd < -52367.5) { // 1715
          return 21;
        }
        else if ($mjd >= -52367.5 && $mjd < -52185) { // 1715.5
          return 21;
        }
        else if ($mjd >= -52185 && $mjd < -52002.5) { // 1716
          return 21;
        }
        else if ($mjd >= -52002.5 && $mjd < -51819) { // 1716.5
          return 21;
        }
        else if ($mjd >= -51819 && $mjd < -51636.5) { // 1717
          return 21;
        }
        else if ($mjd >= -51636.5 && $mjd < -51454) { // 1717.5
          return 21;
        }
        else if ($mjd >= -51454 && $mjd < -51271.5) { // 1718
          return 21;
        }
        else if ($mjd >= -51271.5 && $mjd < -51089) { // 1718.5
          return 21;
        }
        else if ($mjd >= -51089 && $mjd < -50906.5) { // 1719
          return 21;
        }
        else if ($mjd >= -50906.5 && $mjd < -50724) { // 1719.5
          return 21;
        }
        else if ($mjd >= -50724 && $mjd < -50541.5) { // 1720
          return 21.1;
        }
        else if ($mjd >= -50541.5 && $mjd < -50358) { // 1720.5
          return 21.0;
        }
        else if ($mjd >= -50358 && $mjd < -50175.5) { // 1721
          return 21.0;
        }
        else if ($mjd >= -50175.5 && $mjd < -49993) { // 1721.5
          return 21.0;
        }
        else if ($mjd >= -49993 && $mjd < -49810.5) { // 1722
          return 20.9;
        }
        else if ($mjd >= -49810.5 && $mjd < -49628) { // 1722.5
          return 20.8;
        }
        else if ($mjd >= -49628 && $mjd < -49445.5) { // 1723
          return 20.7;
        }
        else if ($mjd >= -49445.5 && $mjd < -49263) { // 1723.5
          return 20.6;
        }
        else if ($mjd >= -49263 && $mjd < -49080.5) { // 1724
          return 20.4;
        }
        else if ($mjd >= -49080.5 && $mjd < -48897) { // 1724.5
          return 20.2;
        }
        else if ($mjd >= -48897 && $mjd < -48714.5) { // 1725
          return 20.0;
        }
        else if ($mjd >= -48714.5 && $mjd < -48532) { // 1725.5
          return 19.7;
        }
        else if ($mjd >= -48532 && $mjd < -48349.5) { // 1726
          return 19.4;
        }
        else if ($mjd >= -48349.5 && $mjd < -48167) { // 1726.5
          return 19.1;
        }
        else if ($mjd >= -48167 && $mjd < -47984.5) { // 1727
          return 18.7;
        }
        else if ($mjd >= -47984.5 && $mjd < -47802) { // 1727.5
          return 18.3;
        }
        else if ($mjd >= -47802 && $mjd < -47619.5) { // 1728
          return 17.8;
        }
        else if ($mjd >= -47619.5 && $mjd < -47436) { // 1728.5
          return 17.4;
        }
        else if ($mjd >= -47436 && $mjd < -47253.5) { // 1729
          return 17.0;
        }
        else if ($mjd >= -47253.5 && $mjd < -47071) { // 1729.5
          return 16.8;
        }
        else if ($mjd >= -47071 && $mjd < -46888.5) { // 1730
          return 16.6;
        }
        else if ($mjd >= -46888.5 && $mjd < -46706) { // 1730.5
          return 16.4;
        }
        else if ($mjd >= -46706 && $mjd < -46523.5) { // 1731
          return 16.1;
        }
        else if ($mjd >= -46523.5 && $mjd < -46341) { // 1731.5
          return 15.9;
        }
        else if ($mjd >= -46341 && $mjd < -46158.5) { // 1732
          return 15.7;
        }
        else if ($mjd >= -46158.5 && $mjd < -45975) { // 1732.5
          return 15.5;
        }
        else if ($mjd >= -45975 && $mjd < -45792.5) { // 1733
          return 15.3;
        }
        else if ($mjd >= -45792.5 && $mjd < -45610) { // 1733.5
          return 15.0;
        }
        else if ($mjd >= -45610 && $mjd < -45427.5) { // 1734
          return 14.7;
        }
        else if ($mjd >= -45427.5 && $mjd < -45245) { // 1734.5
          return 14.5;
        }
        else if ($mjd >= -45245 && $mjd < -45062.5) { // 1735
          return 14.3;
        }
        else if ($mjd >= -45062.5 && $mjd < -44880) { // 1735.5
          return 14.2;
        }
        else if ($mjd >= -44880 && $mjd < -44697.5) { // 1736
          return 14.1;
        }
        else if ($mjd >= -44697.5 && $mjd < -44514) { // 1736.5
          return 14.1;
        }
        else if ($mjd >= -44514 && $mjd < -44331.5) { // 1737
          return 14.1;
        }
        else if ($mjd >= -44331.5 && $mjd < -44149) { // 1737.5
          return 13.9;
        }
        else if ($mjd >= -44149 && $mjd < -43966.5) { // 1738
          return 13.7;
        }
        else if ($mjd >= -43966.5 && $mjd < -43784) { // 1738.5
          return 13.6;
        }
        else if ($mjd >= -43784 && $mjd < -43601.5) { // 1739
          return 13.5;
        }
        else if ($mjd >= -43601.5 && $mjd < -43419) { // 1739.5
          return 13.5;
        }
        else if ($mjd >= -43419 && $mjd < -43236.5) { // 1740
          return 13.5;
        }
        else if ($mjd >= -43236.5 && $mjd < -43053) { // 1740.5
          return 13.5;
        }
        else if ($mjd >= -43053 && $mjd < -42870.5) { // 1741
          return 13.4;
        }
        else if ($mjd >= -42870.5 && $mjd < -42688) { // 1741.5
          return 13.4;
        }
        else if ($mjd >= -42688 && $mjd < -42505.5) { // 1742
          return 13.4;
        }
        else if ($mjd >= -42505.5 && $mjd < -42323) { // 1742.5
          return 13.4;
        }
        else if ($mjd >= -42323 && $mjd < -42140.5) { // 1743
          return 13.3;
        }
        else if ($mjd >= -42140.5 && $mjd < -41958) { // 1743.5
          return 13.3;
        }
        else if ($mjd >= -41958 && $mjd < -41775.5) { // 1744
          return 13.2;
        }
        else if ($mjd >= -41775.5 && $mjd < -41592) { // 1744.5
          return 13.2;
        }
        else if ($mjd >= -41592 && $mjd < -41409.5) { // 1745
          return 13.2;
        }
        else if ($mjd >= -41409.5 && $mjd < -41227) { // 1745.5
          return 13.1;
        }
        else if ($mjd >= -41227 && $mjd < -41044.5) { // 1746
          return 13.1;
        }
        else if ($mjd >= -41044.5 && $mjd < -40862) { // 1746.5
          return 13.1;
        }
        else if ($mjd >= -40862 && $mjd < -40679.5) { // 1747
          return 13.0;
        }
        else if ($mjd >= -40679.5 && $mjd < -40497) { // 1747.5
          return 13.2;
        }
        else if ($mjd >= -40497 && $mjd < -40314.5) { // 1748
          return 13.3;
        }
        else if ($mjd >= -40314.5 && $mjd < -40131) { // 1748.5
          return 13.4;
        }
        else if ($mjd >= -40131 && $mjd < -39948.5) { // 1749
          return 13.5;
        }
        else if ($mjd >= -39948.5 && $mjd < -39766) { // 1749.5
          return 13.6;
        }
        else if ($mjd >= -39766 && $mjd < -39583.5) { // 1750
          return 13.7;
        }
        else if ($mjd >= -39583.5 && $mjd < -39401) { // 1750.5
          return 13.8;
        }
        else if ($mjd >= -39401 && $mjd < -39218.5) { // 1751
          return 13.9;
        }
        else if ($mjd >= -39218.5 && $mjd < -39036) { // 1751.5
          return 14.0;
        }
        else if ($mjd >= -39036 && $mjd < -38853.5) { // 1752
          return 14.0;
        }
        else if ($mjd >= -38853.5 && $mjd < -38670) { // 1752.5
          return 14.1;
        }
        else if ($mjd >= -38670 && $mjd < -38487.5) { // 1753
          return 14.1;
        }
        else if ($mjd >= -38487.5 && $mjd < -38305) { // 1753.5
          return 14.1;
        }
        else if ($mjd >= -38305 && $mjd < -38122.5) { // 1754
          return 14.1;
        }
        else if ($mjd >= -38122.5 && $mjd < -37940) { // 1754.5
          return 14.2;
        }
        else if ($mjd >= -37940 && $mjd < -37757.5) { // 1755
          return 14.3;
        }
        else if ($mjd >= -37757.5 && $mjd < -37575) { // 1755.5
          return 14.4;
        }
        else if ($mjd >= -37575 && $mjd < -37392.5) { // 1756
          return 14.4;
        }
        else if ($mjd >= -37392.5 && $mjd < -37209) { // 1756.5
          return 14.5;
        }
        else if ($mjd >= -37209 && $mjd < -37026.5) { // 1757
          return 14.6;
        }
        else if ($mjd >= -37026.5 && $mjd < -36844) { // 1757.5
          return 14.6;
        }
        else if ($mjd >= -36844 && $mjd < -36661.5) { // 1758
          return 14.7;
        }
        else if ($mjd >= -36661.5 && $mjd < -36479) { // 1758.5
          return 14.7;
        }
        else if ($mjd >= -36479 && $mjd < -36296.5) { // 1759
          return 14.7;
        }
        else if ($mjd >= -36296.5 && $mjd < -36114) { // 1759.5
          return 14.8;
        }
        else if ($mjd >= -36114 && $mjd < -35931.5) { // 1760
          return 14.8;
        }
        else if ($mjd >= -35931.5 && $mjd < -35748) { // 1760.5
          return 14.9;
        }
        else if ($mjd >= -35748 && $mjd < -35565.5) { // 1761
          return 14.9;
        }
        else if ($mjd >= -35565.5 && $mjd < -35383) { // 1761.5
          return 15.0;
        }
        else if ($mjd >= -35383 && $mjd < -35200.5) { // 1762
          return 15.0;
        }
        else if ($mjd >= -35200.5 && $mjd < -35018) { // 1762.5
          return 15.1;
        }
        else if ($mjd >= -35018 && $mjd < -34835.5) { // 1763
          return 15.2;
        }
        else if ($mjd >= -34835.5 && $mjd < -34653) { // 1763.5
          return 15.3;
        }
        else if ($mjd >= -34653 && $mjd < -34470.5) { // 1764
          return 15.4;
        }
        else if ($mjd >= -34470.5 && $mjd < -34287) { // 1764.5
          return 15.5;
        }
        else if ($mjd >= -34287 && $mjd < -34104.5) { // 1765
          return 15.6;
        }
        else if ($mjd >= -34104.5 && $mjd < -33922) { // 1765.5
          return 15.6;
        }
        else if ($mjd >= -33922 && $mjd < -33739.5) { // 1766
          return 15.6;
        }
        else if ($mjd >= -33739.5 && $mjd < -33557) { // 1766.5
          return 15.8;
        }
        else if ($mjd >= -33557 && $mjd < -33374.5) { // 1767
          return 15.9;
        }
        else if ($mjd >= -33374.5 && $mjd < -33192) { // 1767.5
          return 15.9;
        }
        else if ($mjd >= -33192 && $mjd < -33009.5) { // 1768
          return 15.9;
        }
        else if ($mjd >= -33009.5 && $mjd < -32826) { // 1768.5
          return 15.8;
        }
        else if ($mjd >= -32826 && $mjd < -32643.5) { // 1769
          return 15.7;
        }
        else if ($mjd >= -32643.5 && $mjd < -32461) { // 1769.5
          return 15.8;
        }
        else if ($mjd >= -32461 && $mjd < -32278.5) { // 1770
          return 15.7;
        }
        else if ($mjd >= -32278.5 && $mjd < -32096) { // 1770.5
          return 15.7;
        }
        else if ($mjd >= -32096 && $mjd < -31913.5) { // 1771
          return 15.7;
        }
        else if ($mjd >= -31913.5 && $mjd < -31731) { // 1771.5
          return 15.8;
        }
        else if ($mjd >= -31731 && $mjd < -31548.5) { // 1772
          return 15.9;
        }
        else if ($mjd >= -31548.5 && $mjd < -31365) { // 1772.5
          return 16.1;
        }
        else if ($mjd >= -31365 && $mjd < -31182.5) { // 1773
          return 16.1;
        }
        else if ($mjd >= -31182.5 && $mjd < -31000) { // 1773.5
          return 16.0;
        }
        else if ($mjd >= -31000 && $mjd < -30817.5) { // 1774
          return 15.9;
        }
        else if ($mjd >= -30817.5 && $mjd < -30635) { // 1774.5
          return 15.9;
        }
        else if ($mjd >= -30635 && $mjd < -30452.5) { // 1775
          return 15.7;
        }
        else if ($mjd >= -30452.5 && $mjd < -30270) { // 1775.5
          return 15.4;
        }
        else if ($mjd >= -30270 && $mjd < -30087.5) { // 1776
          return 15.3;
        }
        else if ($mjd >= -30087.5 && $mjd < -29904) { // 1776.5
          return 15.4;
        }
        else if ($mjd >= -29904 && $mjd < -29721.5) { // 1777
          return 15.5;
        }
        else if ($mjd >= -29721.5 && $mjd < -29539) { // 1777.5
          return 15.6;
        }
        else if ($mjd >= -29539 && $mjd < -29356.5) { // 1778
          return 15.6;
        }
        else if ($mjd >= -29356.5 && $mjd < -29174) { // 1778.5
          return 15.6;
        }
        else if ($mjd >= -29174 && $mjd < -28991.5) { // 1779
          return 15.6;
        }
        else if ($mjd >= -28991.5 && $mjd < -28809) { // 1779.5
          return 15.6;
        }
        else if ($mjd >= -28809 && $mjd < -28626.5) { // 1780
          return 15.6;
        }
        else if ($mjd >= -28626.5 && $mjd < -28443) { // 1780.5
          return 15.6;
        }
        else if ($mjd >= -28443 && $mjd < -28260.5) { // 1781
          return 15.5;
        }
        else if ($mjd >= -28260.5 && $mjd < -28078) { // 1781.5
          return 15.5;
        }
        else if ($mjd >= -28078 && $mjd < -27895.5) { // 1782
          return 15.4;
        }
        else if ($mjd >= -27895.5 && $mjd < -27713) { // 1782.5
          return 15.3;
        }
        else if ($mjd >= -27713 && $mjd < -27530.5) { // 1783
          return 15.2;
        }
        else if ($mjd >= -27530.5 && $mjd < -27348) { // 1783.5
          return 15.1;
        }
        else if ($mjd >= -27348 && $mjd < -27165.5) { // 1784
          return 14.9;
        }
        else if ($mjd >= -27165.5 && $mjd < -26982) { // 1784.5
          return 14.8;
        }
        else if ($mjd >= -26982 && $mjd < -26799.5) { // 1785
          return 14.6;
        }
        else if ($mjd >= -26799.5 && $mjd < -26617) { // 1785.5
          return 14.4;
        }
        else if ($mjd >= -26617 && $mjd < -26434.5) { // 1786
          return 14.3;
        }
        else if ($mjd >= -26434.5 && $mjd < -26252) { // 1786.5
          return 14.2;
        }
        else if ($mjd >= -26252 && $mjd < -26069.5) { // 1787
          return 14.1;
        }
        else if ($mjd >= -26069.5 && $mjd < -25887) { // 1787.5
          return 14.2;
        }
        else if ($mjd >= -25887 && $mjd < -25704.5) { // 1788
          return 14.2;
        }
        else if ($mjd >= -25704.5 && $mjd < -25521) { // 1788.5
          return 13.9;
        }
        else if ($mjd >= -25521 && $mjd < -25338.5) { // 1789
          return 13.7;
        }
        else if ($mjd >= -25338.5 && $mjd < -25156) { // 1789.5
          return 13.5;
        }
        else if ($mjd >= -25156 && $mjd < -24973.5) { // 1790
          return 13.3;
        }
        else if ($mjd >= -24973.5 && $mjd < -24791) { // 1790.5
          return 13.1;
        }
        else if ($mjd >= -24791 && $mjd < -24608.5) { // 1791
          return 13.0;
        }
        else if ($mjd >= -24608.5 && $mjd < -24426) { // 1791.5
          return 13.2;
        }
        else if ($mjd >= -24426 && $mjd < -24243.5) { // 1792
          return 13.2;
        }
        else if ($mjd >= -24243.5 && $mjd < -24060) { // 1792.5
          return 13.1;
        }
        else if ($mjd >= -24060 && $mjd < -23877.5) { // 1793
          return 13.1;
        }
        else if ($mjd >= -23877.5 && $mjd < -23695) { // 1793.5
          return 13.2;
        }
        else if ($mjd >= -23695 && $mjd < -23512.5) { // 1794
          return 13.3;
        }
        else if ($mjd >= -23512.5 && $mjd < -23330) { // 1794.5
          return 13.5;
        }
        else if ($mjd >= -23330 && $mjd < -23147.5) { // 1795
          return 13.5;
        }
        else if ($mjd >= -23147.5 && $mjd < -22965) { // 1795.5
          return 13.4;
        }
        else if ($mjd >= -22965 && $mjd < -22782.5) { // 1796
          return 13.2;
        }
        else if ($mjd >= -22782.5 && $mjd < -22599) { // 1796.5
          return 13.2;
        }
        else if ($mjd >= -22599 && $mjd < -22416.5) { // 1797
          return 13.1;
        }
        else if ($mjd >= -22416.5 && $mjd < -22234) { // 1797.5
          return 13.1;
        }
        else if ($mjd >= -22234 && $mjd < -22051.5) { // 1798
          return 13.0;
        }
        else if ($mjd >= -22051.5 && $mjd < -21869) { // 1798.5
          return 12.8;
        }
        else if ($mjd >= -21869 && $mjd < -21686.5) { // 1799
          return 12.6;
        }
        else if ($mjd >= -21686.5 && $mjd < -21504) { // 1799.5
          return 12.7;
        }
        else if ($mjd >= -21504 && $mjd < -21321.5) { // 1800
          return 12.6;
        }
        else if ($mjd >= -21321.5 && $mjd < -21139) { // 1800.5
          return 12.3;
        }
        else if ($mjd >= -21139 && $mjd < -20956.5) { // 1801
          return 12.0;
        }
        else if ($mjd >= -20956.5 && $mjd < -20774) { // 1801.5
          return 11.9;
        }
        else if ($mjd >= -20774 && $mjd < -20591.5) { // 1802
          return 11.8;
        }
        else if ($mjd >= -20591.5 && $mjd < -20409) { // 1802.5
          return 11.6;
        }
        else if ($mjd >= -20409 && $mjd < -20226.5) { // 1803
          return 11.4;
        }
        else if ($mjd >= -20226.5 && $mjd < -20044) { // 1803.5
          return 11.2;
        }
        else if ($mjd >= -20044 && $mjd < -19861.5) { // 1804
          return 11.1;
        }
        else if ($mjd >= -19861.5 && $mjd < -19678) { // 1804.5
          return 11.1;
        }
        else if ($mjd >= -19678 && $mjd < -19495.5) { // 1805
          return 11.1;
        }
        else if ($mjd >= -19495.5 && $mjd < -19313) { // 1805.5
          return 11.1;
        }
        else if ($mjd >= -19313 && $mjd < -19130.5) { // 1806
          return 11.1;
        }
        else if ($mjd >= -19130.5 && $mjd < -18948) { // 1806.5
          return 11.2;
        }
        else if ($mjd >= -18948 && $mjd < -18765.5) { // 1807
          return 11.1;
        }
        else if ($mjd >= -18765.5 && $mjd < -18583) { // 1807.5
          return 11.1;
        }
        else if ($mjd >= -18583 && $mjd < -18400.5) { // 1808
          return 11.2;
        }
        else if ($mjd >= -18400.5 && $mjd < -18217) { // 1808.5
          return 11.4;
        }
        else if ($mjd >= -18217 && $mjd < -18034.5) { // 1809
          return 11.5;
        }
        else if ($mjd >= -18034.5 && $mjd < -17852) { // 1809.5
          return 11.3;
        }
        else if ($mjd >= -17852 && $mjd < -17669.5) { // 1810
          return 11.2;
        }
        else if ($mjd >= -17669.5 && $mjd < -17487) { // 1810.5
          return 11.4;
        }
        else if ($mjd >= -17487 && $mjd < -17304.5) { // 1811
          return 11.7;
        }
        else if ($mjd >= -17304.5 && $mjd < -17122) { // 1811.5
          return 11.9;
        }
        else if ($mjd >= -17122 && $mjd < -16939.5) { // 1812
          return 11.9;
        }
        else if ($mjd >= -16939.5 && $mjd < -16756) { // 1812.5
          return 11.9;
        }
        else if ($mjd >= -16756 && $mjd < -16573.5) { // 1813
          return 11.8;
        }
        else if ($mjd >= -16573.5 && $mjd < -16391) { // 1813.5
          return 11.7;
        }
        else if ($mjd >= -16391 && $mjd < -16208.5) { // 1814
          return 11.8;
        }
        else if ($mjd >= -16208.5 && $mjd < -16026) { // 1814.5
          return 11.8;
        }
        else if ($mjd >= -16026 && $mjd < -15843.5) { // 1815
          return 11.8;
        }
        else if ($mjd >= -15843.5 && $mjd < -15661) { // 1815.5
          return 11.7;
        }
        else if ($mjd >= -15661 && $mjd < -15478.5) { // 1816
          return 11.6;
        }
        else if ($mjd >= -15478.5 && $mjd < -15295) { // 1816.5
          return 11.6;
        }
        else if ($mjd >= -15295 && $mjd < -15112.5) { // 1817
          return 11.5;
        }
        else if ($mjd >= -15112.5 && $mjd < -14930) { // 1817.5
          return 11.5;
        }
        else if ($mjd >= -14930 && $mjd < -14747.5) { // 1818
          return 11.4;
        }
        else if ($mjd >= -14747.5 && $mjd < -14565) { // 1818.5
          return 11.4;
        }
        else if ($mjd >= -14565 && $mjd < -14382.5) { // 1819
          return 11.3;
        }
        else if ($mjd >= -14382.5 && $mjd < -14200) { // 1819.5
          return 11.3;
        }
        else if ($mjd >= -14200 && $mjd < -14017.5) { // 1820
          return 11.13;
        }
        else if ($mjd >= -14017.5 && $mjd < -13834) { // 1820.5
          return 11.16;
        }
        else if ($mjd >= -13834 && $mjd < -13651.5) { // 1821
          return 10.94;
        }
        else if ($mjd >= -13651.5 && $mjd < -13469) { // 1821.5
          return 10.72;
        }
        else if ($mjd >= -13469 && $mjd < -13286.5) { // 1822
          return 10.29;
        }
        else if ($mjd >= -13286.5 && $mjd < -13104) { // 1822.5
          return 10.04;
        }
        else if ($mjd >= -13104 && $mjd < -12921.5) { // 1823
          return 9.94;
        }
        else if ($mjd >= -12921.5 && $mjd < -12739) { // 1823.5
          return 9.91;
        }
        else if ($mjd >= -12739 && $mjd < -12556.5) { // 1824
          return 9.88;
        }
        else if ($mjd >= -12556.5 && $mjd < -12373) { // 1824.5
          return 9.86;
        }
        else if ($mjd >= -12373 && $mjd < -12190.5) { // 1825
          return 9.72;
        }
        else if ($mjd >= -12190.5 && $mjd < -12008) { // 1825.5
          return 9.67;
        }
        else if ($mjd >= -12008 && $mjd < -11825.5) { // 1826
          return 9.66;
        }
        else if ($mjd >= -11825.5 && $mjd < -11643) { // 1826.5
          return 9.64;
        }
        else if ($mjd >= -11643 && $mjd < -11460.5) { // 1827
          return 9.51;
        }
        else if ($mjd >= -11460.5 && $mjd < -11278) { // 1827.5
          return 9.40;
        }
        else if ($mjd >= -11278 && $mjd < -11095.5) { // 1828
          return 9.21;
        }
        else if ($mjd >= -11095.5 && $mjd < -10912) { // 1828.5
          return 9.00;
        }
        else if ($mjd >= -10912 && $mjd < -10729.5) { // 1829
          return 8.60;
        }
        else if ($mjd >= -10729.5 && $mjd < -10547) { // 1829.5
          return 8.29;
        }
        else if ($mjd >= -10547 && $mjd < -10364.5) { // 1830
          return 7.95;
        }
        else if ($mjd >= -10364.5 && $mjd < -10182) { // 1830.5
          return 7.73;
        }
        else if ($mjd >= -10182 && $mjd < -9999.5) { // 1831
          return 7.59;
        }
        else if ($mjd >= -9999.5 && $mjd < -9817) { // 1831.5
          return 7.49;
        }
        else if ($mjd >= -9817 && $mjd < -9634.5) { // 1832
          return 7.36;
        }
        else if ($mjd >= -9634.5 && $mjd < -9451) { // 1832.5
          return 7.26;
        }
        else if ($mjd >= -9451 && $mjd < -9268.5) { // 1833
          return 7.10;
        }
        else if ($mjd >= -9268.5 && $mjd < -9086) { // 1833.5
          return 7.00;
        }
        else if ($mjd >= -9086 && $mjd < -8903.5) { // 1834
          return 6.89;
        }
        else if ($mjd >= -8903.5 && $mjd < -8721) { // 1834.5
          return 6.82;
        }
        else if ($mjd >= -8721 && $mjd < -8538.5) { // 1835
          return 6.73;
        }
        else if ($mjd >= -8538.5 && $mjd < -8356) { // 1835.5
          return 6.64;
        }
        else if ($mjd >= -8356 && $mjd < -8173.5) { // 1836
          return 6.39;
        }
        else if ($mjd >= -8173.5 && $mjd < -7990) { // 1836.5
          return 6.28;
        }
        else if ($mjd >= -7990 && $mjd < -7807.5) { // 1837
          return 6.25;
        }
        else if ($mjd >= -7807.5 && $mjd < -7625) { // 1837.5
          return 6.27;
        }
        else if ($mjd >= -7625 && $mjd < -7442.5) { // 1838
          return 6.25;
        }
        else if ($mjd >= -7442.5 && $mjd < -7260) { // 1838.5
          return 6.27;
        }
        else if ($mjd >= -7260 && $mjd < -7077.5) { // 1839
          return 6.22;
        }
        else if ($mjd >= -7077.5 && $mjd < -6895) { // 1839.5
          return 6.24;
        }
        else if ($mjd >= -6895 && $mjd < -6712.5) { // 1840
          return 6.22;
        }
        else if ($mjd >= -6712.5 && $mjd < -6529) { // 1840.5
          return 6.27;
        }
        else if ($mjd >= -6529 && $mjd < -6346.5) { // 1841
          return 6.30;
        }
        else if ($mjd >= -6346.5 && $mjd < -6164) { // 1841.5
          return 6.36;
        }
        else if ($mjd >= -6164 && $mjd < -5981.5) { // 1842
          return 6.35;
        }
        else if ($mjd >= -5981.5 && $mjd < -5799) { // 1842.5
          return 6.37;
        }
        else if ($mjd >= -5799 && $mjd < -5616.5) { // 1843
          return 6.32;
        }
        else if ($mjd >= -5616.5 && $mjd < -5434) { // 1843.5
          return 6.33;
        }
        else if ($mjd >= -5434 && $mjd < -5251.5) { // 1844
          return 6.33;
        }
        else if ($mjd >= -5251.5 && $mjd < -5068) { // 1844.5
          return 6.37;
        }
        else if ($mjd >= -5068 && $mjd < -4885.5) { // 1845
          return 6.37;
        }
        else if ($mjd >= -4885.5 && $mjd < -4703) { // 1845.5
          return 6.41;
        }
        else if ($mjd >= -4703 && $mjd < -4520.5) { // 1846
          return 6.40;
        }
        else if ($mjd >= -4520.5 && $mjd < -4338) { // 1846.5
          return 6.44;
        }
        else if ($mjd >= -4338 && $mjd < -4155.5) { // 1847
          return 6.46;
        }
        else if ($mjd >= -4155.5 && $mjd < -3973) { // 1847.5
          return 6.51;
        }
        else if ($mjd >= -3973 && $mjd < -3790.5) { // 1848
          return 6.48;
        }
        else if ($mjd >= -3790.5 && $mjd < -3607) { // 1848.5
          return 6.51;
        }
        else if ($mjd >= -3607 && $mjd < -3424.5) { // 1849
          return 6.53;
        }
        else if ($mjd >= -3424.5 && $mjd < -3242) { // 1849.5
          return 6.58;
        }
        else if ($mjd >= -3242 && $mjd < -3059.5) { // 1850
          return 6.55;
        }
        else if ($mjd >= -3059.5 && $mjd < -2877) { // 1850.5
          return 6.61;
        }
        else if ($mjd >= -2877 && $mjd < -2694.5) { // 1851
          return 6.69;
        }
        else if ($mjd >= -2694.5 && $mjd < -2512) { // 1851.5
          return 6.80;
        }
        else if ($mjd >= -2512 && $mjd < -2329.5) { // 1852
          return 6.84;
        }
        else if ($mjd >= -2329.5 && $mjd < -2146) { // 1852.5
          return 6.94;
        }
        else if ($mjd >= -2146 && $mjd < -1963.5) { // 1853
          return 7.03;
        }
        else if ($mjd >= -1963.5 && $mjd < -1781) { // 1853.5
          return 7.13;
        }
        else if ($mjd >= -1781 && $mjd < -1598.5) { // 1854
          return 7.15;
        }
        else if ($mjd >= -1598.5 && $mjd < -1416) { // 1854.5
          return 7.22;
        }
        else if ($mjd >= -1416 && $mjd < -1233.5) { // 1855
          return 7.26;
        }
        else if ($mjd >= -1233.5 && $mjd < -1051) { // 1855.5
          return 7.30;
        }
        else if ($mjd >= -1051 && $mjd < -868.5) { // 1856
          return 7.23;
        }
        else if ($mjd >= -868.5 && $mjd < -685) { // 1856.5
          return 7.22;
        }
        else if ($mjd >= -685 && $mjd < -502.5) { // 1857
          return 7.21;
        }
        else if ($mjd >= -502.5 && $mjd < -320) { // 1857.5
          return 7.20;
        }
        else if ($mjd >= -320 && $mjd < -137.5) { // 1858
          return 6.99;
        }
        else if ($mjd >= -137.5 && $mjd < 45) { // 1858.5
          return 6.98;
        }
        else if ($mjd >= 45 && $mjd < 227.5) { // 1859
          return 7.19;
        }
        else if ($mjd >= 227.5 && $mjd < 410) { // 1859.5
          return 7.36;
        }
        else if ($mjd >= 410 && $mjd < 592.5) { // 1860
          return 7.35;
        }
        else if ($mjd >= 592.5 && $mjd < 776) { // 1860.5
          return 7.39;
        }
        else if ($mjd >= 776 && $mjd < 958.5) { // 1861
          return 7.41;
        }
        else if ($mjd >= 958.5 && $mjd < 1141) { // 1861.5
          return 7.45;
        }
        else if ($mjd >= 1141 && $mjd < 1323.5) { // 1862
          return 7.36;
        }
        else if ($mjd >= 1323.5 && $mjd < 1506) { // 1862.5
          return 7.18;
        }
        else if ($mjd >= 1506 && $mjd < 1688.5) { // 1863
          return 6.95;
        }
        else if ($mjd >= 1688.5 && $mjd < 1871) { // 1863.5
          return 6.72;
        }
        else if ($mjd >= 1871 && $mjd < 2053.5) { // 1864
          return 6.45;
        }
        else if ($mjd >= 2053.5 && $mjd < 2237) { // 1864.5
          return 6.24;
        }
        else if ($mjd >= 2237 && $mjd < 2419.5) { // 1865
          return 5.92;
        }
        else if ($mjd >= 2419.5 && $mjd < 2602) { // 1865.5
          return 5.59;
        }
        else if ($mjd >= 2602 && $mjd < 2784.5) { // 1866
          return 5.15;
        }
        else if ($mjd >= 2784.5 && $mjd < 2967) { // 1866.5
          return 4.67;
        }
        else if ($mjd >= 2967 && $mjd < 3149.5) { // 1867
          return 4.11;
        }
        else if ($mjd >= 3149.5 && $mjd < 3332) { // 1867.5
          return 3.52;
        }
        else if ($mjd >= 3332 && $mjd < 3514.5) { // 1868
          return 2.94;
        }
        else if ($mjd >= 3514.5 && $mjd < 3698) { // 1868.5
          return 2.47;
        }
        else if ($mjd >= 3698 && $mjd < 3880.5) { // 1869
          return 1.97;
        }
        else if ($mjd >= 3880.5 && $mjd < 4063) { // 1869.5
          return 1.52;
        }
        else if ($mjd >= 4063 && $mjd < 4245.5) { // 1870
          return 1.04;
        }
        else if ($mjd >= 4245.5 && $mjd < 4428) { // 1870.5
          return 0.60;
        }
        else if ($mjd >= 4428 && $mjd < 4610.5) { // 1871
          return 0.11;
        }
        else if ($mjd >= 4610.5 && $mjd < 4793) { // 1871.5
          return -0.34;
        }
        else if ($mjd >= 4793 && $mjd < 4975.5) { // 1872
          return -0.82;
        }
        else if ($mjd >= 4975.5 && $mjd < 5159) { // 1872.5
          return -1.25;
        }
        else if ($mjd >= 5159 && $mjd < 5341.5) { // 1873
          return -1.70;
        }
        else if ($mjd >= 5341.5 && $mjd < 5524) { // 1873.5
          return -2.08;
        }
        else if ($mjd >= 5524 && $mjd < 5706.5) { // 1874
          return -2.48;
        }
        else if ($mjd >= 5706.5 && $mjd < 5889) { // 1874.5
          return -2.82;
        }
        else if ($mjd >= 5889 && $mjd < 6071.5) { // 1875
          return -3.19;
        }
        else if ($mjd >= 6071.5 && $mjd < 6254) { // 1875.5
          return -3.50;
        }
        else if ($mjd >= 6254 && $mjd < 6436.5) { // 1876
          return -3.84;
        }
        else if ($mjd >= 6436.5 && $mjd < 6620) { // 1876.5
          return -4.14;
        }
        else if ($mjd >= 6620 && $mjd < 6802.5) { // 1877
          return -4.43;
        }
        else if ($mjd >= 6802.5 && $mjd < 6985) { // 1877.5
          return -4.59;
        }
        else if ($mjd >= 6985 && $mjd < 7167.5) { // 1878
          return -4.79;
        }
        else if ($mjd >= 7167.5 && $mjd < 7350) { // 1878.5
          return -4.92;
        }
        else if ($mjd >= 7350 && $mjd < 7532.5) { // 1879
          return -5.09;
        }
        else if ($mjd >= 7532.5 && $mjd < 7715) { // 1879.5
          return -5.24;
        }
        else if ($mjd >= 7715 && $mjd < 7897.5) { // 1880
          return -5.36;
        }
        else if ($mjd >= 7897.5 && $mjd < 8081) { // 1880.5
          return -5.34;
        }
        else if ($mjd >= 8081 && $mjd < 8263.5) { // 1881
          return -5.37;
        }
        else if ($mjd >= 8263.5 && $mjd < 8446) { // 1881.5
          return -5.32;
        }
        else if ($mjd >= 8446 && $mjd < 8628.5) { // 1882
          return -5.34;
        }
        else if ($mjd >= 8628.5 && $mjd < 8811) { // 1882.5
          return -5.33;
        }
        else if ($mjd >= 8811 && $mjd < 8993.5) { // 1883
          return -5.40;
        }
        else if ($mjd >= 8993.5 && $mjd < 9176) { // 1883.5
          return -5.47;
        }
        else if ($mjd >= 9176 && $mjd < 9358.5) { // 1884
          return -5.58;
        }
        else if ($mjd >= 9358.5 && $mjd < 9542) { // 1884.5
          return -5.66;
        }
        else if ($mjd >= 9542 && $mjd < 9724.5) { // 1885
          return -5.74;
        }
        else if ($mjd >= 9724.5 && $mjd < 9907) { // 1885.5
          return -5.68;
        }
        else if ($mjd >= 9907 && $mjd < 10089.5) { // 1886
          return -5.69;
        }
        else if ($mjd >= 10089.5 && $mjd < 10272) { // 1886.5
          return -5.65;
        }
        else if ($mjd >= 10272 && $mjd < 10454.5) { // 1887
          return -5.67;
        }
        else if ($mjd >= 10454.5 && $mjd < 10637) { // 1887.5
          return -5.68;
        }
        else if ($mjd >= 10637 && $mjd < 10819.5) { // 1888
          return -5.73;
        }
        else if ($mjd >= 10819.5 && $mjd < 11003) { // 1888.5
          return -5.72;
        }
        else if ($mjd >= 11003 && $mjd < 11185.5) { // 1889
          return -5.78;
        }
        else if ($mjd >= 11185.5 && $mjd < 11368) { // 1889.5
          return -5.79;
        }
        else if ($mjd >= 11368 && $mjd < 11550.5) { // 1890
          return -5.86;
        }
        else if ($mjd >= 11550.5 && $mjd < 11733) { // 1890.5
          return -5.89;
        }
        else if ($mjd >= 11733 && $mjd < 11915.5) { // 1891
          return -6.01;
        }
        else if ($mjd >= 11915.5 && $mjd < 12098) { // 1891.5
          return -6.13;
        }
        else if ($mjd >= 12098 && $mjd < 12280.5) { // 1892
          return -6.28;
        }
        else if ($mjd >= 12280.5 && $mjd < 12464) { // 1892.5
          return -6.41;
        }
        else if ($mjd >= 12464 && $mjd < 12646.5) { // 1893
          return -6.53;
        }
        else if ($mjd >= 12646.5 && $mjd < 12829) { // 1893.5
          return -6.49;
        }
        else if ($mjd >= 12829 && $mjd < 13011.5) { // 1894
          return -6.50;
        }
        else if ($mjd >= 13011.5 && $mjd < 13194) { // 1894.5
          return -6.45;
        }
        else if ($mjd >= 13194 && $mjd < 13376.5) { // 1895
          return -6.41;
        }
        else if ($mjd >= 13376.5 && $mjd < 13559) { // 1895.5
          return -6.26;
        }
        else if ($mjd >= 13559 && $mjd < 13741.5) { // 1896
          return -6.11;
        }
        else if ($mjd >= 13741.5 && $mjd < 13925) { // 1896.5
          return -5.90;
        }
        else if ($mjd >= 13925 && $mjd < 14107.5) { // 1897
          return -5.63;
        }
        else if ($mjd >= 14107.5 && $mjd < 14290) { // 1897.5
          return -5.13;
        }
        else if ($mjd >= 14290 && $mjd < 14472.5) { // 1898
          return -4.68;
        }
        else if ($mjd >= 14472.5 && $mjd < 14655) { // 1898.5
          return -4.19;
        }
        else if ($mjd >= 14655 && $mjd < 14837.5) { // 1899
          return -3.72;
        }
        else if ($mjd >= 14837.5 && $mjd < 15020) { // 1899.5
          return -3.21;
        }
        else if ($mjd >= 15020 && $mjd < 15202.5) { // 1900
          return -2.70;
        }
        else if ($mjd >= 15202.5 && $mjd < 15385) { // 1900.5
          return -2.09;
        }
        else if ($mjd >= 15385 && $mjd < 15567.5) { // 1901
          return -1.48;
        }
        else if ($mjd >= 15567.5 && $mjd < 15750) { // 1901.5
          return -0.75;
        }
        else if ($mjd >= 15750 && $mjd < 15932.5) { // 1902
          return -0.08;
        }
        else if ($mjd >= 15932.5 && $mjd < 16115) { // 1902.5
          return 0.62;
        }
        else if ($mjd >= 16115 && $mjd < 16297.5) { // 1903
          return 1.26;
        }
        else if ($mjd >= 16297.5 && $mjd < 16480) { // 1903.5
          return 1.95;
        }
        else if ($mjd >= 16480 && $mjd < 16662.5) { // 1904
          return 2.59;
        }
        else if ($mjd >= 16662.5 && $mjd < 16846) { // 1904.5
          return 3.28;
        }
        else if ($mjd >= 16846 && $mjd < 17028.5) { // 1905
          return 3.92;
        }
        else if ($mjd >= 17028.5 && $mjd < 17211) { // 1905.5
          return 4.61;
        }
        else if ($mjd >= 17211 && $mjd < 17393.5) { // 1906
          return 5.20;
        }
        else if ($mjd >= 17393.5 && $mjd < 17576) { // 1906.5
          return 5.73;
        }
        else if ($mjd >= 17576 && $mjd < 17758.5) { // 1907
          return 6.29;
        }
        else if ($mjd >= 17758.5 && $mjd < 17941) { // 1907.5
          return 7.00;
        }
        else if ($mjd >= 17941 && $mjd < 18123.5) { // 1908
          return 7.68;
        }
        else if ($mjd >= 18123.5 && $mjd < 18307) { // 1908.5
          return 8.45;
        }
        else if ($mjd >= 18307 && $mjd < 18489.5) { // 1909
          return 9.13;
        }
        else if ($mjd >= 18489.5 && $mjd < 18672) { // 1909.5
          return 9.78;
        }
        else if ($mjd >= 18672 && $mjd < 18854.5) { // 1910
          return 10.38;
        }
        else if ($mjd >= 18854.5 && $mjd < 19037) { // 1910.5
          return 10.99;
        }
        else if ($mjd >= 19037 && $mjd < 19219.5) { // 1911
          return 11.64;
        }
        else if ($mjd >= 19219.5 && $mjd < 19402) { // 1911.5
          return 12.47;
        }
        else if ($mjd >= 19402 && $mjd < 19584.5) { // 1912
          return 13.23;
        }
        else if ($mjd >= 19584.5 && $mjd < 19768) { // 1912.5
          return 14.00;
        }
        else if ($mjd >= 19768 && $mjd < 19950.5) { // 1913
          return 14.69;
        }
        else if ($mjd >= 19950.5 && $mjd < 20133) { // 1913.5
          return 15.38;
        }
        else if ($mjd >= 20133 && $mjd < 20315.5) { // 1914
          return 16.00;
        }
        else if ($mjd >= 20315.5 && $mjd < 20498) { // 1914.5
          return 16.64;
        }
        else if ($mjd >= 20498 && $mjd < 20680.5) { // 1915
          return 17.19;
        }
        else if ($mjd >= 20680.5 && $mjd < 20863) { // 1915.5
          return 17.72;
        }
        else if ($mjd >= 20863 && $mjd < 21045.5) { // 1916
          return 18.19;
        }
        else if ($mjd >= 21045.5 && $mjd < 21229) { // 1916.5
          return 18.67;
        }
        else if ($mjd >= 21229 && $mjd < 21411.5) { // 1917
          return 19.13;
        }
        else if ($mjd >= 21411.5 && $mjd < 21594) { // 1917.5
          return 19.69;
        }
        else if ($mjd >= 21594 && $mjd < 21776.5) { // 1918
          return 20.14;
        }
        else if ($mjd >= 21776.5 && $mjd < 21959) { // 1918.5
          return 20.54;
        }
        else if ($mjd >= 21959 && $mjd < 22141.5) { // 1919
          return 20.86;
        }
        else if ($mjd >= 22141.5 && $mjd < 22324) { // 1919.5
          return 21.14;
        }
        else if ($mjd >= 22324 && $mjd < 22506.5) { // 1920
          return 21.41;
        }
        else if ($mjd >= 22506.5 && $mjd < 22690) { // 1920.5
          return 21.78;
        }
        else if ($mjd >= 22690 && $mjd < 22872.5) { // 1921
          return 22.06;
        }
        else if ($mjd >= 22872.5 && $mjd < 23055) { // 1921.5
          return 22.30;
        }
        else if ($mjd >= 23055 && $mjd < 23237.5) { // 1922
          return 22.51;
        }
        else if ($mjd >= 23237.5 && $mjd < 23420) { // 1922.5
          return 22.79;
        }
        else if ($mjd >= 23420 && $mjd < 23602.5) { // 1923
          return 23.01;
        }
        else if ($mjd >= 23602.5 && $mjd < 23785) { // 1923.5
          return 23.29;
        }
        else if ($mjd >= 23785 && $mjd < 23967.5) { // 1924
          return 23.46;
        }
        else if ($mjd >= 23967.5 && $mjd < 24151) { // 1924.5
          return 23.55;
        }
        else if ($mjd >= 24151 && $mjd < 24333.5) { // 1925
          return 23.63;
        }
        else if ($mjd >= 24333.5 && $mjd < 24516) { // 1925.5
          return 23.80;
        }
        else if ($mjd >= 24516 && $mjd < 24698.5) { // 1926
          return 23.95;
        }
        else if ($mjd >= 24698.5 && $mjd < 24881) { // 1926.5
          return 24.25;
        }
        else if ($mjd >= 24881 && $mjd < 25063.5) { // 1927
          return 24.39;
        }
        else if ($mjd >= 25063.5 && $mjd < 25246) { // 1927.5
          return 24.42;
        }
        else if ($mjd >= 25246 && $mjd < 25428.5) { // 1928
          return 24.34;
        }
        else if ($mjd >= 25428.5 && $mjd < 25612) { // 1928.5
          return 24.22;
        }
        else if ($mjd >= 25612 && $mjd < 25794.5) { // 1929
          return 24.10;
        }
        else if ($mjd >= 25794.5 && $mjd < 25977) { // 1929.5
          return 24.08;
        }
        else if ($mjd >= 25977 && $mjd < 26159.5) { // 1930
          return 24.02;
        }
        else if ($mjd >= 26159.5 && $mjd < 26342) { // 1930.5
          return 24.04;
        }
        else if ($mjd >= 26342 && $mjd < 26524.5) { // 1931
          return 23.98;
        }
        else if ($mjd >= 26524.5 && $mjd < 26707) { // 1931.5
          return 23.91;
        }
        else if ($mjd >= 26707 && $mjd < 26889.5) { // 1932
          return 23.89;
        }
        else if ($mjd >= 26889.5 && $mjd < 27073) { // 1932.5
          return 23.95;
        }
        else if ($mjd >= 27073 && $mjd < 27255.5) { // 1933
          return 23.93;
        }
        else if ($mjd >= 27255.5 && $mjd < 27438) { // 1933.5
          return 23.92;
        }
        else if ($mjd >= 27438 && $mjd < 27620.5) { // 1934
          return 23.88;
        }
        else if ($mjd >= 27620.5 && $mjd < 27803) { // 1934.5
          return 23.94;
        }
        else if ($mjd >= 27803 && $mjd < 27985.5) { // 1935
          return 23.91;
        }
        else if ($mjd >= 27985.5 && $mjd < 28168) { // 1935.5
          return 23.82;
        }
        else if ($mjd >= 28168 && $mjd < 28350.5) { // 1936
          return 23.76;
        }
        else if ($mjd >= 28350.5 && $mjd < 28534) { // 1936.5
          return 23.87;
        }
        else if ($mjd >= 28534 && $mjd < 28716.5) { // 1937
          return 23.91;
        }
        else if ($mjd >= 28716.5 && $mjd < 28899) { // 1937.5
          return 23.95;
        }
        else if ($mjd >= 28899 && $mjd < 29081.5) { // 1938
          return 23.96;
        }
        else if ($mjd >= 29081.5 && $mjd < 29264) { // 1938.5
          return 24.00;
        }
        else if ($mjd >= 29264 && $mjd < 29446.5) { // 1939
          return 24.04;
        }
        else if ($mjd >= 29446.5 && $mjd < 29629) { // 1939.5
          return 24.20;
        }
        else if ($mjd >= 29629 && $mjd < 29811.5) { // 1940
          return 24.35;
        }
        else if ($mjd >= 29811.5 && $mjd < 29995) { // 1940.5
          return 24.61;
        }
        else if ($mjd >= 29995 && $mjd < 30177.5) { // 1941
          return 24.82;
        }
        else if ($mjd >= 30177.5 && $mjd < 30360) { // 1941.5
          return 25.09;
        }
        else if ($mjd >= 30360 && $mjd < 30542.5) { // 1942
          return 25.30;
        }
        else if ($mjd >= 30542.5 && $mjd < 30725) { // 1942.5
          return 25.56;
        }
        else if ($mjd >= 30725 && $mjd < 30907.5) { // 1943
          return 25.77;
        }
        else if ($mjd >= 30907.5 && $mjd < 31090) { // 1943.5
          return 26.05;
        }
        else if ($mjd >= 31090 && $mjd < 31272.5) { // 1944
          return 26.27;
        }
        else if ($mjd >= 31272.5 && $mjd < 31456) { // 1944.5
          return 26.54;
        }
        else if ($mjd >= 31456 && $mjd < 31638.5) { // 1945
          return 26.76;
        }
        else if ($mjd >= 31638.5 && $mjd < 31821) { // 1945.5
          return 27.04;
        }
        else if ($mjd >= 31821 && $mjd < 32003.5) { // 1946
          return 27.27;
        }
        else if ($mjd >= 32003.5 && $mjd < 32186) { // 1946.5
          return 27.55;
        }
        else if ($mjd >= 32186 && $mjd < 32368.5) { // 1947
          return 27.77;
        }
        else if ($mjd >= 32368.5 && $mjd < 32551) { // 1947.5
          return 28.03;
        }
        else if ($mjd >= 32551 && $mjd < 32733.5) { // 1948
          return 28.25;
        }
        else if ($mjd >= 32733.5 && $mjd < 32917) { // 1948.5
          return 28.50;
        }
        else if ($mjd >= 32917 && $mjd < 33099.5) { // 1949
          return 28.70;
        }
        else if ($mjd >= 33099.5 && $mjd < 33282) { // 1949.5
          return 28.95;
        }
        else if ($mjd >= 33282 && $mjd < 33464.5) { // 1950
          return 29.15;
        }
        else if ($mjd >= 33464.5 && $mjd < 33647) { // 1950.5
          return 29.38;
        }
        else if ($mjd >= 33647 && $mjd < 33829.5) { // 1951
          return 29.57;
        }
        else if ($mjd >= 33829.5 && $mjd < 34012) { // 1951.5
          return 29.80;
        }
        else if ($mjd >= 34012 && $mjd < 34194.5) { // 1952
          return 29.97;
        }
        else if ($mjd >= 34194.5 && $mjd < 34378) { // 1952.5
          return 30.19;
        }
        else if ($mjd >= 34378 && $mjd < 34560.5) { // 1953
          return 30.36;
        }
        else if ($mjd >= 34560.5 && $mjd < 34743) { // 1953.5
          return 30.57;
        }
        else if ($mjd >= 34743 && $mjd < 34925.5) { // 1954
          return 30.72;
        }
        else if ($mjd >= 34925.5 && $mjd < 35108) { // 1954.5
          return 30.93;
        }
        else if ($mjd >= 35108 && $mjd < 35290.5) { // 1955
          return 31.07;
        }
        else if ($mjd >= 35290.5 && $mjd < 35473) { // 1955.5
          return 31.24;
        }
        else if ($mjd >= 35473 && $mjd < 35655.5) { // 1956
          return 31.349;
        }
        else if ($mjd >= 35655.5 && $mjd < 35839) { // 1956.5
          return 31.516;
        }
        else if ($mjd >= 35839 && $mjd < 36021.5) { // 1957
          return 31.677;
        }
        else if ($mjd >= 36021.5 && $mjd < 36204) { // 1957.5
          return 31.923;
        }
        else if ($mjd >= 36204 && $mjd < 36386.5) { // 1958
          return 32.166;
        }
        else if ($mjd >= 36386.5 && $mjd < 36569) { // 1958.5
          return 32.449;
        }
        else if ($mjd >= 36569 && $mjd < 36751.5) { // 1959
          return 32.671;
        }
        else if ($mjd >= 36751.5 && $mjd < 36934) { // 1959.5
          return 32.919;
        }
        else if ($mjd >= 36934 && $mjd < 37116.5) { // 1960
          return 33.150;
        }
        else if ($mjd >= 37116.5 && $mjd < 37300) { // 1960.5
          return 33.397;
        }
        else if ($mjd >= 37300 && $mjd < 37482.5) { // 1961
          return 33.584;
        }
        else if ($mjd >= 37482.5 && $mjd < 37665) { // 1961.5
          return 33.804;
        }
        else if ($mjd >= 37665 && $mjd < 37847.5) { // 1962
          return 33.992;
        }
        else if ($mjd >= 37847.5 && $mjd < 38030) { // 1962.5
          return 34.240;
        }
        else if ($mjd >= 38030 && $mjd < 38212.5) { // 1963
          return 34.466;
        }
        else if ($mjd >= 38212.5 && $mjd < 38395) { // 1963.5
          return 34.731;
        }
        else if ($mjd >= 38395 && $mjd < 38577.5) { // 1964
          return 35.030;
        }
        else if ($mjd >= 38577.5 && $mjd < 38761) { // 1964.5
          return 35.400;
        }
        else if ($mjd >= 38761 && $mjd < 38943.5) { // 1965
          return 35.738;
        }
        else if ($mjd >= 38943.5 && $mjd < 39126) { // 1965.5
          return 36.147;
        }
        else if ($mjd >= 39126 && $mjd < 39308.5) { // 1966
          return 36.546;
        }
        else if ($mjd >= 39308.5 && $mjd < 39491) { // 1966.5
          return 36.995;
        }
        else if ($mjd >= 39491 && $mjd < 39673.5) { // 1967
          return 37.429;
        }
        else if ($mjd >= 39673.5 && $mjd < 39856) { // 1967.5
          return 37.879;
        }
        else if ($mjd >= 39856 && $mjd < 40038.5) { // 1968
          return 38.291;
        }
        else if ($mjd >= 40038.5 && $mjd < 40222) { // 1968.5
          return 38.753;
        }
        else if ($mjd >= 40222 && $mjd < 40404.5) { // 1969
          return 39.204;
        }
        else if ($mjd >= 40404.5 && $mjd < 40587) { // 1969.5
          return 39.707;
        }
        else if ($mjd >= 40587 && $mjd < 40769.5) { // 1970
          return 40.182;
        }
        else if ($mjd >= 40769.5 && $mjd < 40952) { // 1970.5
          return 40.706;
        }
        else if ($mjd >= 40952 && $mjd < 41134.5) { // 1971
          return 41.170;
        }
        else if ($mjd >= 41134.5 && $mjd < 41317) { // 1971.5
          return 41.686;
        }
        else if ($mjd >= 41317 && $mjd < 41499.5) { // 1972
          return 42.227;
        }
        else if ($mjd >= 41499.5 && $mjd < 41683) { // 1972.5
          return 42.825;
        }
        else if ($mjd >= 41683 && $mjd < 41865.5) { // 1973
          return 43.373;
        }
        else if ($mjd >= 41865.5 && $mjd < 42048) { // 1973.5
          return 43.959;
        }
        else if ($mjd >= 42048 && $mjd < 42230.5) { // 1974
          return 44.486;
        }
        else if ($mjd >= 42230.5 && $mjd < 42413) { // 1974.5
          return 44.997;
        }
        else if ($mjd >= 42413 && $mjd < 42595.5) { // 1975
          return 45.477;
        }
        else if ($mjd >= 42595.5 && $mjd < 42778) { // 1975.5
          return 45.983;
        }
        else if ($mjd >= 42778 && $mjd < 42960.5) { // 1976
          return 46.458;
        }
        else if ($mjd >= 42960.5 && $mjd < 43144) { // 1976.5
          return 46.997;
        }
        else if ($mjd >= 43144 && $mjd < 43326.5) { // 1977
          return 47.521;
        }
        else if ($mjd >= 43326.5 && $mjd < 43509) { // 1977.5
          return 48.034;
        }
        else if ($mjd >= 43509 && $mjd < 43691.5) { // 1978
          return 48.535;
        }
        else if ($mjd >= 43691.5 && $mjd < 43874) { // 1978.5
          return 49.099;
        }
        else if ($mjd >= 43874 && $mjd < 44056.5) { // 1979
          return 49.589;
        }
        else if ($mjd >= 44056.5 && $mjd < 44239) { // 1979.5
          return 50.102;
        }
        else if ($mjd >= 44239 && $mjd < 44421.5) { // 1980
          return 50.540;
        }
        else if ($mjd >= 44421.5 && $mjd < 44605) { // 1980.5
          return 50.975;
        }
        else if ($mjd >= 44605 && $mjd < 44787.5) { // 1981
          return 51.382;
        }
        else if ($mjd >= 44787.5 && $mjd < 44970) { // 1981.5
          return 51.810;
        }
        else if ($mjd >= 44970 && $mjd < 45152.5) { // 1982
          return 52.168;
        }
        else if ($mjd >= 45152.5 && $mjd < 45335) { // 1982.5
          return 52.572;
        }
        else if ($mjd >= 45335 && $mjd < 45517.5) { // 1983
          return 52.957;
        }
        else if ($mjd >= 45517.5 && $mjd < 45700) { // 1983.5
          return 53.434;
        }
        else if ($mjd >= 45700 && $mjd < 45882.5) { // 1984
          return 53.789;
        }


        return null;
    }

    public static function getLowerInclusiveBound(): ?float
    {
        return -73733;
    }

    public static function getUpperBound(): ?float
    {
        return 45882.5;
    }

    public static function getSource(): DeltaTLookupSource
    {
        return DeltaTLookupSource::USNOHistoric;
    }
}
