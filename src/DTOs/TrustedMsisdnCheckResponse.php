<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TrustedMsisdnCheckResponse extends DTO
{
    public bool $exists;
}
