<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\N2fa\Resource2\Pin\ByPinId\Resend\Voice\Post;

use \SDKRuntime\Models\DTO;

final class Response2002 extends DTO
{
    public string $callStatus;

    public string $externalMessageId;

    public string $ncStatus;

    public string $pinId;

    public string $smsStatus;

    public string $to;
}
