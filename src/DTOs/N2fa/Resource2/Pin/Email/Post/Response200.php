<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Pin\Email\Post;

use \InfobipSDK\DTOs\StartEmailAuthenticationResponse\EmailStatus;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public EmailStatus $emailStatus;

    public string $pinId;

    public string $to;
}
