<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ValidateEmailAddressesContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXWwwFormUrlencoded = 'application/x-www-form-urlencoded';
}
