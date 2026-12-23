<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WhatsAppMessageContentType: string
{
    case AUDIO = 'AUDIO';
    case BUTTON = 'BUTTON';
    case CAROUSEL = 'CAROUSEL';
    case DOCUMENT = 'DOCUMENT';
    case IMAGE = 'IMAGE';
    case LISTModel = 'LIST';
    case LOCATION = 'LOCATION';
    case LOCATIONREQUEST = 'LOCATION_REQUEST';
    case STICKER = 'STICKER';
    case TEXT = 'TEXT';
    case URLBUTTON = 'URL_BUTTON';
    case VIDEO = 'VIDEO';
}
