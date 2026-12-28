<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Theme;

use \SDKRuntime\Models\DTO;

final class Images extends DTO
{
    public string $backgroundImageId;

    public string $logoImageId;
}
