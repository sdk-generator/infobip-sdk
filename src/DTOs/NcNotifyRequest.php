<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class NcNotifyRequest extends DTO
{
    public string $notifyContentType;

    public string $notifyUrl;

    #[Required, Items(min: 1)]
    public Strings $to;
}
