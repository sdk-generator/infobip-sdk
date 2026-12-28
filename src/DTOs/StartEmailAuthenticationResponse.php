<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\N2fa\Resource2\Pin\Email\Post\EmailStatus;
use \SDKRuntime\Models\DTO;

final class StartEmailAuthenticationResponse extends DTO
{
    public EmailStatus $emailStatus;

    public string $pinId;

    public string $to;
}
