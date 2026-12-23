<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RecordingType: string
{
    case AUDIO = 'AUDIO';
    case AUDIOANDVIDEO = 'AUDIO_AND_VIDEO';
}
