<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum VideoFilterModeApiModel: string
{
    case BACKGROUNDBLUR = 'BACKGROUND_BLUR';
    case FACETRACK = 'FACE_TRACK';
    case NONE = 'NONE';
    case VIRTUALBACKGROUND = 'VIRTUAL_BACKGROUND';
}
