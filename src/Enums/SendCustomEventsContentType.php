<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SendCustomEventsContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationJsonPatchJson = 'application/json-patch+json';
    case TextJson = 'text/json';
}
