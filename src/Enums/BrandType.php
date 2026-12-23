<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum BrandType: string
{
    case TENDLCGOVERNMENT = 'TENDLC_GOVERNMENT';
    case TENDLCNONPROFIT = 'TENDLC_NON_PROFIT';
    case TENDLCPRIVATECOMPANY = 'TENDLC_PRIVATE_COMPANY';
    case TENDLCPUBLICCOMPANY = 'TENDLC_PUBLIC_COMPANY';
}
