<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Line\Resource1\Messages\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AltUri extends DTO
{
    #[Length(min: 0, max: 1000)]
    public string $desktop;
}
