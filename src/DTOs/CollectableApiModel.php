<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Ccaas\Voice\Resource2\AwayAudioMessage\ByWorkingHoursConfigId\Get\Action;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CollectableApiModel extends DTO
{
    #[Required]
    public Action $action;

    #[Required, Length(min: 1, max: 36)]
    public string $code;

    #[Required, Length(min: 1, max: 64)]
    public string $value;
}
