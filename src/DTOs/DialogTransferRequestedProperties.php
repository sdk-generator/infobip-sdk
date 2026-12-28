<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class DialogTransferRequestedProperties extends DTO
{
    public string $referTo;

    public string $transferId;

    public Call $transferorCall;
}
