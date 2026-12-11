<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Specifies whether the audio is from a file source or text-to-speech
 *
 * Used by:
 * - b979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866.AudioSourceTypeApiModel
 */
enum AudioSourceTypeApiModelEnum: string
{
    case FILE = 'FILE';
    case TTS = 'TTS';
}
