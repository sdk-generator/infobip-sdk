<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class StartAuthenticationResponse extends DTO
{
    public string $callStatus;

    public string $externalMessageId;

    public string $ncStatus;

    public string $pinId;

    public string $smsStatus;

    public string $to;
}
