<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SenderAction: string
{
    case MARKSEEN = 'MARK_SEEN';
    case TYPINGOFF = 'TYPING_OFF';
    case TYPINGON = 'TYPING_ON';
}
