<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventDefinitionCreateResourceFields;
use \SDKRuntime\Attributes\{Items, NullableField, Pattern, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"fields":{"anyOf":[{"type":"null"},{"uniqueItems":true}]}}}')]
final class B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventDefinitionCreateResource extends DTO
{
    #[Pattern('^[a-zA-Z0-9]{0,36}$'), NullableField]
    public ?string $definitionId;

    public ?string $description;

    #[Items(max: 120), NullableField]
    public ?B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventDefinitionCreateResourceFields $fields;

    #[Pattern('^[a-zA-Z0-9]{0,36}$'), NullableField]
    public ?string $templateId;

    public ?string $title;
}
