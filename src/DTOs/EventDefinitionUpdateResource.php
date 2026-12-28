<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EventFieldResourceArray;
use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class EventDefinitionUpdateResource extends DTO
{
    #[Length(max: 2000), NullableField]
    public ?string $description;

    #[Length(max: 120), NullableField]
    public ?EventFieldResourceArray $fields;

    #[Required, Length(min: 1, max: 100)]
    public string $title;
}
