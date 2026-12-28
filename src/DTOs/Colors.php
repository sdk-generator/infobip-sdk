<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Colors extends DTO
{
    public string $background;

    public string $primary;

    public string $primaryText;
}
