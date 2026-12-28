<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MediaTypeApiModel;
use \SDKRuntime\Attributes\{Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class AgentRecordingConfigApiModel extends DTO
{
    #[ResponseOnly]
    public string $agentId;

    public bool $enabled;

    #[ResponseOnly]
    public int $enabledChangedAt;

    public bool $inbound;

    #[Required]
    public MediaTypeApiModel $mediaType;

    public bool $outbound;

    public bool $useDefault;
}
