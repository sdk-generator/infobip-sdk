<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum KakaoSangdamOutboundContentType: string
{
    case BUTTONLIST = 'BUTTON_LIST';
    case IMAGE = 'IMAGE';
    case TERMINATESESSION = 'TERMINATE_SESSION';
    case TEXT = 'TEXT';
}
