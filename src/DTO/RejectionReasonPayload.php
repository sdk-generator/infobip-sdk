<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class RejectionReasonPayload extends DTO
{
    public string $description;

    public string $errorCode;
}
