<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum DtmfType: string
{
    case INBAND = 'INBAND';
    case RFC2833 = 'RFC2833';
}
