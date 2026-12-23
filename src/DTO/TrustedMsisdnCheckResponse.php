<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class TrustedMsisdnCheckResponse extends DTO
{
    public bool $exists;
}
