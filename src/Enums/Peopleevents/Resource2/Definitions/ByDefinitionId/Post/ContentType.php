<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Peopleevents\Resource2\Definitions\ByDefinitionId\Post;

enum ContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationJsonPatchJson = 'application/json-patch+json';
    case TextJson = 'text/json';
}
