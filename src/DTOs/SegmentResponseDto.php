<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{EventClauseDtoArray, ValueMap};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SegmentResponseDto extends DTO
{
    public string $createdAt;

    public string $description;

    public EventClauseDtoArray $events;

    #[Required]
    public int $id;

    public string $modifiedAt;

    #[Required]
    public string $name;

    public ValueMap $query;
}
