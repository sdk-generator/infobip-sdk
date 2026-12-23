<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingType;
use \SDKRuntime\Attributes\{Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866AgentRecordingConfigApiModel extends DTO
{
    #[ResponseOnly]
    public string $agentId;

    public bool $enabled;

    #[ResponseOnly]
    public int $enabledChangedAt;

    public bool $inbound;

    #[Required]
    public N287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8RecordingType $mediaType;

    public bool $outbound;

    public bool $useDefault;
}
