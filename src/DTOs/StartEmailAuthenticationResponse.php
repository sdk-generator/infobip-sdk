<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class StartEmailAuthenticationResponse extends DTO
{
    public EmailStatus2 $emailStatus;

    public string $pinId;

    public string $to;
}
