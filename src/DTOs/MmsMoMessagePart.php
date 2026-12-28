<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MmsMoMessagePart extends DTO
{
    public string $contentId;

    public string $contentType;

    public string $origin;

    public string $value;
}
