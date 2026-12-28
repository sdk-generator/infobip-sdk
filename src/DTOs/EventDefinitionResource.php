<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EventFieldResourceArray;
use \InfobipSDK\Enums\{EventDefinitionCategory, EventDefinitionSubcategory};
use \SDKRuntime\Models\DTO;

final class EventDefinitionResource extends DTO
{
    public ?EventDefinitionCategory $category;

    public ?string $definitionId;

    public ?string $description;

    public ?EventFieldResourceArray $fields;

    public bool $isInternalDefinition;

    public ?EventDefinitionSubcategory $subcategory;

    public ?string $title;
}
