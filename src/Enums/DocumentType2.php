<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum DocumentType2: string
{
    case IRSCP575 = 'IRS_CP575';
    case IRSTAXEXEMPTSTATUSLETTER = 'IRS_TAX_EXEMPT_STATUS_LETTER';
    case OTHER = 'OTHER';
}
