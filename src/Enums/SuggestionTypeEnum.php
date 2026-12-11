<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - b839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62.SuggestionType
 * - c4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913.RcsTemplateSuggestionType
 */
enum SuggestionTypeEnum: string
{
    case CREATECALENDAREVENT = 'CREATE_CALENDAR_EVENT';
    case DIALPHONE = 'DIAL_PHONE';
    case OPENURL = 'OPEN_URL';
    case REPLY = 'REPLY';
    case REQUESTLOCATION = 'REQUEST_LOCATION';
    case SHOWLOCATION = 'SHOW_LOCATION';
}
