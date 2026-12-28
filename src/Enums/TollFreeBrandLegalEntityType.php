<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TollFreeBrandLegalEntityType: string
{
    case GOVERNMENT = 'GOVERNMENT';
    case NONPROFIT = 'NON_PROFIT';
    case PRIVATECOMPANY = 'PRIVATE_COMPANY';
    case PUBLICCOMPANY = 'PUBLIC_COMPANY';
    case SOLEPROPRIETOR = 'SOLE_PROPRIETOR';
}
