<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class KoreaOptions extends DTO
{
    #[Length(min: 0, max: 66)]
    public string $title;
}
