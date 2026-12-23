<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ExternalAutomaticReviewStatus: string
{
    case COMPLIANT = 'COMPLIANT';
    case NONCOMPLIANT = 'NON_COMPLIANT';
    case PROCESSING = 'PROCESSING';
}
