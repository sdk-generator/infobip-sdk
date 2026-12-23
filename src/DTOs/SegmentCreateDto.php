<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{SegmentCreateDtoEvents, ValueMap};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SegmentCreateDto extends DTO
{
    public string $description;

    public SegmentCreateDtoEvents $events;

    #[Required]
    public string $name;

    public ValueMap $query;
}
