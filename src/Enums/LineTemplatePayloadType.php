<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum LineTemplatePayloadType: string
{
    case BUTTONS = 'BUTTONS';
    case CAROUSEL = 'CAROUSEL';
    case CONFIRM = 'CONFIRM';
    case IMAGECAROUSEL = 'IMAGE_CAROUSEL';
}
