<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Webrtc\Resource1\Recordings\Get;

enum Status: string
{
    case FAILED = 'FAILED';
    case PARTIALLYFAILED = 'PARTIALLY_FAILED';
    case SUCCESSFUL = 'SUCCESSFUL';
}
