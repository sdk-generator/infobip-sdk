<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\LineOa\Resource1\Logs\Get;

enum ActionType: string
{
    case CAMERA = 'CAMERA';
    case CAMERAROLL = 'CAMERAROLL';
    case DATETIMEPICKER = 'DATETIMEPICKER';
    case LOCATION = 'LOCATION';
    case MESSAGE = 'MESSAGE';
    case POSTBACK = 'POSTBACK';
    case URI = 'URI';
}
