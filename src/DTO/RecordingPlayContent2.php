<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PublicPlayContentType;
use \SDKRuntime\Models\DTO;

final class RecordingPlayContent2 extends DTO
{
    public PublicPlayContentType $type;

    public string $fileId;
}
