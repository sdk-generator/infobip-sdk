<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of audio content
 *
 * Used by:
 * - 13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a.AudioContentType
 */
enum AudioContentTypeEnum: string
{
    case FILE = 'FILE';
    case URL = 'URL';
}
