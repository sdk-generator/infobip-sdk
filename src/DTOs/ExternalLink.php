<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ExternalLink extends DTO
{
    #[Length(min: 0, max: 30)]
    public string $label;

    #[Length(min: 0, max: 1000)]
    public string $linkUri;
}
