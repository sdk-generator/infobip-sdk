<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\People\Resource2\Companies\Persons;

enum PatchContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
