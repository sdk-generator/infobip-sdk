<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\RecordingType;
use \SDKRuntime\Attributes\{Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class AccountRecordingConfigApiModel extends DTO
{
    public bool $autoCompose;

    public bool $enabled;

    #[ResponseOnly]
    public int $enabledChangedAt;

    public bool $inbound;

    #[Required]
    public RecordingType $mediaType;

    public bool $outbound;
}
