<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N94dad8b938c4159f751dc1ff0b70e7beab7409955ce0b31399dbe9488973d3a6DtmfSendRequest extends DTO
{
    public StringMap $customData;

    #[Required]
    public string $dtmf;
}
