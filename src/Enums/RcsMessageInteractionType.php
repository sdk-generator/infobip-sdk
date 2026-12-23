<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsMessageInteractionType: string
{
    case BASICMESSAGE = 'BASIC_MESSAGE';
    case RICHMEDIAMESSAGE = 'RICH_MEDIA_MESSAGE';
    case RICHMESSAGE = 'RICH_MESSAGE';
    case SINGLEMESSAGE = 'SINGLE_MESSAGE';
}
