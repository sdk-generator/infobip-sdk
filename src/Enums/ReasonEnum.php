<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Template rejection reason.
 *
 * Used by:
 * - f9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16bea.Reason
 */
enum ReasonEnum: string
{
    case ABUSIVECONTENT = 'ABUSIVE_CONTENT';
    case INCORRECTCATEGORY = 'INCORRECT_CATEGORY';
    case INVALIDFORMAT = 'INVALID_FORMAT';
    case NONE = 'NONE';
    case SCAM = 'SCAM';
    case UNKNOWN = 'UNKNOWN';
}
