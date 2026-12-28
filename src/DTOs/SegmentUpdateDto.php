<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{EventClauseDtoArray, ValueMap};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SegmentUpdateDto extends DTO
{
    public string $description;

    public EventClauseDtoArray $events;

    #[Required]
    public string $name;

    public ValueMap $query;
}
