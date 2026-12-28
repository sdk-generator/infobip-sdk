<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VoiceNumberMaskingActionDetails extends DTO
{
    public string $description;

    public MoActionType $type;

    #[Required]
    public string $voiceNumberMaskingConfigKey;
}
