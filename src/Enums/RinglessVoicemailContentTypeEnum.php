<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - c458987719005e1c822046538c51d16d2c79d2de6023cbe1c10ca159b32352d7.RinglessVoicemailContentType
 */
enum RinglessVoicemailContentTypeEnum: string
{
    case AUDIOID = 'AUDIO_ID';
    case AUDIOURL = 'AUDIO_URL';
    case TEXT = 'TEXT';
}
