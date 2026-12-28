<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MmsHttpForwardAction extends DTO
{
    public string $description;

    public MoActionType $type;

    public string $contentFormat;

    #[Required, Length(min: 1)]
    public string $url;
}
