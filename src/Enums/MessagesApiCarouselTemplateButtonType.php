<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiCarouselTemplateButtonType: string
{
    case OPENURL = 'OPEN_URL';
    case PHONENUMBER = 'PHONE_NUMBER';
    case QUICKREPLY = 'QUICK_REPLY';
}
