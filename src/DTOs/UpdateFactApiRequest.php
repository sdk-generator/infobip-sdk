<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UpdateFactApiRequest extends DTO
{
    #[Required, Length(max: 500)]
    public string $description;

    #[Required, Length(max: 100)]
    public string $name;
}
