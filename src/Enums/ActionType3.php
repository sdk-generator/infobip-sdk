<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ActionType3: string
{
    case CAMERA = 'CAMERA';
    case CAMERAROLL = 'CAMERAROLL';
    case DATETIMEPICKER = 'DATETIMEPICKER';
    case LOCATION = 'LOCATION';
    case MESSAGE = 'MESSAGE';
    case POSTBACK = 'POSTBACK';
    case URI = 'URI';
}
