<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class VoiceCallDropActionDetails extends DTO
{
    #[Required]
    public string $description;

    public MoActionType $type;

    #[Required, Length(min: 1)]
    public string $clientUrl;
}
