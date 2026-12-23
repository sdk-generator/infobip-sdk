<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiMessageButtonType: string
{
    case ADDCALENDAREVENT = 'ADD_CALENDAR_EVENT';
    case DIALPHONE = 'DIAL_PHONE';
    case OPENURL = 'OPEN_URL';
    case REPLY = 'REPLY';
    case REQUESTLOCATION = 'REQUEST_LOCATION';
    case SHOWLOCATION = 'SHOW_LOCATION';
}
