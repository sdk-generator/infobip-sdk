<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum EventDefinitionSubcategory: string
{
    case Answers = 'answers';
    case AppleBC = 'appleBC';
    case Blocklist = 'blocklist';
    case Conversations = 'conversations';
    case Email = 'email';
    case Facebook = 'facebook';
    case Forms = 'forms';
    case Inapp = 'inapp';
    case Line = 'line';
    case Mms = 'mms';
    case Mobileapp = 'mobileapp';
    case Moments = 'moments';
    case Push = 'push';
    case Rcs = 'rcs';
    case Sms = 'sms';
    case Viber = 'viber';
    case ViberBot = 'viberBot';
    case Voice = 'voice';
    case Whatsapp = 'whatsapp';
}
