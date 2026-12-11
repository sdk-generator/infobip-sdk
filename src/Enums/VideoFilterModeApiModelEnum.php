<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Background filter mode.
 *
 * Used by:
 * - b979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866.VideoFilterModeApiModel
 */
enum VideoFilterModeApiModelEnum: string
{
    case BACKGROUNDBLUR = 'BACKGROUND_BLUR';
    case FACETRACK = 'FACE_TRACK';
    case NONE = 'NONE';
    case VIRTUALBACKGROUND = 'VIRTUAL_BACKGROUND';
}
