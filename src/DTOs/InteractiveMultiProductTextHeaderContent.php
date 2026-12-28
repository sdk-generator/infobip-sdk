<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveMultiProductTextHeaderContent extends DTO
{
    #[Required]
    public string $type;

    #[Required, Length(min: 1, max: 60)]
    public string $text;
}
