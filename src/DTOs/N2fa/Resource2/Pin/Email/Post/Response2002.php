<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Pin\Email\Post;

use \InfobipSDK\DTOs\EmailStatus2;
use \SDKRuntime\Models\DTO;

final class Response2002 extends DTO
{
    public EmailStatus2 $emailStatus;

    public string $pinId;

    public string $to;
}
