<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Messages extends DTO
{
    public string $expirationText;

    public string $inactiveText;

    public string $welcomeText;
}
