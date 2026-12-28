<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ZaloFollowerMoHttpForwardDocs extends DTO
{
    #[Required]
    public MoActionType $type;

    public string $format;

    #[Required, Length(min: 1)]
    public string $url;
}
