<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class NcNotifyRequest extends DTO
{
    public string $notifyContentType;

    public string $notifyUrl;

    #[Required, Length(min: 1)]
    public Strings $to;
}
