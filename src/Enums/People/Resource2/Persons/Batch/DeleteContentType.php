<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\People\Resource2\Persons\Batch;

enum DeleteContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
