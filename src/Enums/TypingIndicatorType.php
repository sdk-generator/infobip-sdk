<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TypingIndicatorType: string
{
    case TYPINGEND = 'TYPING_END';
    case TYPINGSTART = 'TYPING_START';
}
