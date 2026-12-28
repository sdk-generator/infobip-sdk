<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\PublicPlayContent;

use \InfobipSDK\Enums\PublicPlayContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class RecordingPlayContent extends DTO
{
    public PublicPlayContentType $type;

    #[Required]
    public string $fileId;
}
