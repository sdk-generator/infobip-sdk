<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RinglessVoicemailContentType: string
{
    case AUDIOID = 'AUDIO_ID';
    case AUDIOURL = 'AUDIO_URL';
    case TEXT = 'TEXT';
}
