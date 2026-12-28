<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum KakaoSangdamInboundContentType: string
{
    case AUDIO = 'AUDIO';
    case EXPIREDSESSION = 'EXPIRED_SESSION';
    case FILE = 'FILE';
    case IMAGE = 'IMAGE';
    case TEXT = 'TEXT';
    case VIDEO = 'VIDEO';
}
