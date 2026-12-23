<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class DialogTransferFailedProperties extends DTO
{
    public ErrorCodeInfo $errorCode;

    public bool $finalized;

    public string $transferId;
}
