<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TransferToExternalRequest extends DTO
{
    public string $externalNumber;

    public string $from;
}
