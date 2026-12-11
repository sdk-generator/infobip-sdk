<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Dictates how resolved value will be spoken when using the placeholder.
 *  DEFAULT means that there is no control as to how the value will be spoken and it depends on the TTS engine.
 *  ORDINAL means that the value will be spoken as an ordinal number.
 *  CARDINAL means that the value will be spoken as a cardinal number.
 *
 * Used by:
 * - b979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866.TtsPlaceholderSayAsApiModel
 */
enum TtsPlaceholderSayAsApiModelEnum: string
{
    case CARDINAL = 'CARDINAL';
    case DEFAULT_ = 'DEFAULT';
    case ORDINAL = 'ORDINAL';
}
