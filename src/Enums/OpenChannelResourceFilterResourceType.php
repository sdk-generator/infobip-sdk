<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum OpenChannelResourceFilterResourceType: string
{
    case ALPHANUMERIC = 'ALPHANUMERIC';
    case APPLERESOURCE = 'APPLE_RESOURCE';
    case FACEBOOKRESOURCE = 'FACEBOOK_RESOURCE';
    case KAKAORESOURCE = 'KAKAO_RESOURCE';
    case NUMBER = 'NUMBER';
    case OPENCHANNELRESOURCE = 'OPEN_CHANNEL_RESOURCE';
    case RCSRESOURCE = 'RCS_RESOURCE';
    case VIBERRESOURCE = 'VIBER_RESOURCE';
}
