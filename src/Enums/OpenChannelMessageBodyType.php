<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum OpenChannelMessageBodyType: string
{
    case AUDIO = 'AUDIO';
    case FILE = 'FILE';
    case IMAGE = 'IMAGE';
    case JSON = 'JSON';
    case TEXT = 'TEXT';
}
