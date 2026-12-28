<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum LineDataType: string
{
    case AUDIO = 'AUDIO';
    case FLEX = 'FLEX';
    case IMAGE = 'IMAGE';
    case STICKER = 'STICKER';
    case TEXT = 'TEXT';
    case VIDEO = 'VIDEO';
}
