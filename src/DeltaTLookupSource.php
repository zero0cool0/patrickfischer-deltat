<?php

namespace PatrickFischer\DeltaT;

enum DeltaTLookupSource
{
    case IERSBulltainA;
    case USNOHistoric;
    case USNOPredicted;
    case USNOMeasured;
    case Polynominal;
}