<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ViberBotActionType: string
{
    case LOCATIONPICKER = 'LOCATION_PICKER';
    case NONE = 'NONE';
    case OPENMAP = 'OPEN_MAP';
    case OPENURL = 'OPEN_URL';
    case REPLY = 'REPLY';
    case SHAREPHONE = 'SHARE_PHONE';
}
