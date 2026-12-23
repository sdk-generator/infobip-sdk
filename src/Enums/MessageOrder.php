<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessageOrder: string
{
    case PDFATTOP = 'PDF_AT_TOP';
    case TEXTMESSAGEATTOP = 'TEXT_MESSAGE_AT_TOP';
}
