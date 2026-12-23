<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EventDefinitionResourceFields;
use \InfobipSDK\Enums\{EventDefinitionCategory, EventDefinitionSubcategory};
use \SDKRuntime\Attributes\{NullableField, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"fields":{"anyOf":[{"type":"null"},{"uniqueItems":true}]}}}')]
final class EventDefinitionResource extends DTO
{
    public ?EventDefinitionCategory $category;

    public ?string $definitionId;

    public ?string $description;

    #[NullableField]
    public ?EventDefinitionResourceFields $fields;

    public bool $isInternalDefinition;

    public ?EventDefinitionSubcategory $subcategory;

    public ?string $title;
}
