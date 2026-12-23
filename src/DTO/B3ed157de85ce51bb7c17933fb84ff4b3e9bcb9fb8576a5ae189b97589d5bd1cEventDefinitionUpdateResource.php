<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventDefinitionUpdateResourceFields;
use \SDKRuntime\Attributes\{Items, Length, NullableField, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"fields":{"anyOf":[{"type":"null"},{"uniqueItems":true}]}}}')]
final class B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventDefinitionUpdateResource extends DTO
{
    #[Length(max: 2000), NullableField]
    public ?string $description;

    #[Items(max: 120), NullableField]
    public ?B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventDefinitionUpdateResourceFields $fields;

    #[Required, Length(min: 1, max: 100)]
    public string $title;
}
