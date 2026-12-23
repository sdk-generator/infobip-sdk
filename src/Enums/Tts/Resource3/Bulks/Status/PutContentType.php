<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Tts\Resource3\Bulks\Status;

enum PutContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
