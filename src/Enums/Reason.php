<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Reason: string
{
    case ABUSIVECONTENT = 'ABUSIVE_CONTENT';
    case INCORRECTCATEGORY = 'INCORRECT_CATEGORY';
    case INVALIDFORMAT = 'INVALID_FORMAT';
    case NONE = 'NONE';
    case SCAM = 'SCAM';
    case UNKNOWN = 'UNKNOWN';
}
