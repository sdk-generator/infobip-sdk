<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{SegmentUpdateDtoEvents, ValueMap};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SegmentUpdateDto extends DTO
{
    public string $description;

    public SegmentUpdateDtoEvents $events;

    #[Required]
    public string $name;

    public ValueMap $query;
}
