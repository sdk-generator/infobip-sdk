<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ForwardToPstnActionDetails extends DTO
{
    public string $description;

    public MoActionType $type;

    #[Required, Pattern('^[1-9]\\d{1,14}$'), Length(min: 1)]
    public string $pstnNumber;
}
