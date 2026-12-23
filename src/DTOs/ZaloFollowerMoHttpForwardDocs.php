<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ZaloFollowerMoHttpForwardDocs extends DTO
{
    public MoActionType $type;

    public string $format;

    #[Length(min: 1)]
    public string $url;
}
