<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MediaTypeApiModel;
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
    public MediaTypeApiModel $mediaType;

    public bool $outbound;
}
