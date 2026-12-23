<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Type3;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class ReferralMediaImage extends DTO
{
    public Type3 $type;

    #[RequestOnly]
    public string $url;
}
