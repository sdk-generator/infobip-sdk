<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class InteractionFactApiResponse extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $name;

    #[Required]
    public string $value;
}
