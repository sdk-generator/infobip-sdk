<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MmsMoMessagePart extends DTO
{
    public string $contentId;

    public string $contentType;

    public string $origin;

    public string $value;
}
