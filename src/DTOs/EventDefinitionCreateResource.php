<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EventDefinitionCreateResourceFields;
use \SDKRuntime\Attributes\{Items, NullableField, Pattern, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"fields":{"anyOf":[{"type":"null"},{"uniqueItems":true}]}}}')]
final class EventDefinitionCreateResource extends DTO
{
    #[Pattern('^[a-zA-Z0-9]{0,36}$'), NullableField]
    public ?string $definitionId;

    public ?string $description;

    #[Items(max: 120), NullableField]
    public ?EventDefinitionCreateResourceFields $fields;

    #[Pattern('^[a-zA-Z0-9]{0,36}$'), NullableField]
    public ?string $templateId;

    public ?string $title;
}
