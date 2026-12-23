<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EventDefinitionUpdateResourceFields;
use \SDKRuntime\Attributes\{Items, Length, NullableField, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"fields":{"anyOf":[{"type":"null"},{"uniqueItems":true}]}}}')]
final class EventDefinitionUpdateResource extends DTO
{
    #[Length(max: 2000), NullableField]
    public ?string $description;

    #[Items(max: 120), NullableField]
    public ?EventDefinitionUpdateResourceFields $fields;

    #[Required, Length(min: 1, max: 100)]
    public string $title;
}
