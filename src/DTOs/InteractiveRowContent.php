<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveRowContent extends DTO
{
    #[Length(min: 0, max: 72)]
    public string $description;

    #[Required, Length(min: 1, max: 200)]
    public string $id;

    #[Required, Length(min: 1, max: 24)]
    public string $title;
}
