<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AppealDocumentDocumentType: string
{
    case IRSCP575 = 'IRS_CP575';
    case IRSTAXEXEMPTSTATUSLETTER = 'IRS_TAX_EXEMPT_STATUS_LETTER';
    case OTHER = 'OTHER';
}
