<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventDefinitionResourceFields;
use \InfobipSDK\Enums\{
    Fadcd3a5e2560b383cc614bf34d902f536c2b4a12ddd61a5d337e7d4f40ab864EventDefinitionCategory,
    Fadcd3a5e2560b383cc614bf34d902f536c2b4a12ddd61a5d337e7d4f40ab864EventDefinitionSubcategory
};
use \SDKRuntime\Attributes\{NullableField, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"fields":{"anyOf":[{"type":"null"},{"uniqueItems":true}]}}}')]
final class B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventDefinitionResource extends DTO
{
    public ?Fadcd3a5e2560b383cc614bf34d902f536c2b4a12ddd61a5d337e7d4f40ab864EventDefinitionCategory $category;

    public ?string $definitionId;

    public ?string $description;

    #[NullableField]
    public ?B3ed157de85ce51bb7c17933fb84ff4b3e9bcb9fb8576a5ae189b97589d5bd1cEventDefinitionResourceFields $fields;

    public bool $isInternalDefinition;

    public ?Fadcd3a5e2560b383cc614bf34d902f536c2b4a12ddd61a5d337e7d4f40ab864EventDefinitionSubcategory $subcategory;

    public ?string $title;
}
