<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TerminationReason: string
{
    case HANGUP = 'HANGUP';
    case KEYPHRASE = 'KEY_PHRASE';
    case SILENCE = 'SILENCE';
    case TIMEOUT = 'TIMEOUT';
}
