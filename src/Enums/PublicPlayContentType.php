<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PublicPlayContentType: string
{
    case FILE = 'FILE';
    case RECORDING = 'RECORDING';
    case TEXT = 'TEXT';
    case TTY = 'TTY';
    case URL = 'URL';
}
