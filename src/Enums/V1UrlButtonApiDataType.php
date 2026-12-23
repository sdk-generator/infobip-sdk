<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum V1UrlButtonApiDataType: string
{
    case PHONENUMBER = 'PHONE_NUMBER';
    case QUICKREPLY = 'QUICK_REPLY';
    case URL = 'URL';
}
