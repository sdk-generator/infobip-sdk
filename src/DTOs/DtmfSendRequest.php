<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DtmfSendRequest extends DTO
{
    public StringMap $customData;

    #[Required]
    public string $dtmf;
}
