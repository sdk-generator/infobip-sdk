<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EventFieldResourceArray;
use \SDKRuntime\Attributes\{Length, NullableField, Pattern};
use \SDKRuntime\Models\DTO;

final class EventDefinitionCreateResource extends DTO
{
    #[Pattern('^[a-zA-Z0-9]{0,36}$'), NullableField]
    public ?string $definitionId;

    public ?string $description;

    #[Length(max: 120), NullableField]
    public ?EventFieldResourceArray $fields;

    #[Pattern('^[a-zA-Z0-9]{0,36}$'), NullableField]
    public ?string $templateId;

    public ?string $title;
}
