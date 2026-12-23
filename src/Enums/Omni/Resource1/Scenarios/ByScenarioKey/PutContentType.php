<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Omni\Resource1\Scenarios\ByScenarioKey;

enum PutContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
