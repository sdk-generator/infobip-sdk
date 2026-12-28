<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\DialCallback\Post;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class RecordingPlayContent extends DTO
{
    #[Required, Length(min: 1)]
    public string $fileId;

    #[Wire('type')]
    public const string TYPE = 'RECORDING';
}
