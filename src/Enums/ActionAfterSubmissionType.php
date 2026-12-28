<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ActionAfterSubmissionType: string
{
    case MESSAGE = 'MESSAGE';
    case REDIRECT = 'REDIRECT';
}
