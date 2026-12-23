<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsTemplateSuggestionType: string
{
    case CREATECALENDAREVENT = 'CREATE_CALENDAR_EVENT';
    case DIALPHONE = 'DIAL_PHONE';
    case OPENURL = 'OPEN_URL';
    case REPLY = 'REPLY';
    case REQUESTLOCATION = 'REQUEST_LOCATION';
    case SHOWLOCATION = 'SHOW_LOCATION';
}
