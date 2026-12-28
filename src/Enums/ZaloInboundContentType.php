<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ZaloInboundContentType: string
{
    case AUDIO = 'AUDIO';
    case BUSINESSCARD = 'BUSINESS_CARD';
    case FILE = 'FILE';
    case FOLLOW = 'FOLLOW';
    case GIF = 'GIF';
    case IMAGE = 'IMAGE';
    case LINK = 'LINK';
    case LOCATION = 'LOCATION';
    case RESPONSEBUTTON = 'RESPONSE_BUTTON';
    case STICKER = 'STICKER';
    case TEXT = 'TEXT';
    case UNFOLLOW = 'UNFOLLOW';
    case UNKNOWN = 'UNKNOWN';
    case USERFEEDBACK = 'USER_FEEDBACK';
    case USERSUBMITINFO = 'USER_SUBMIT_INFO';
    case VIDEO = 'VIDEO';
}
