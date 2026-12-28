<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\CallLinkStatusWebhook\Post;

use \InfobipSDK\Enums\FileFormat;
use \SDKRuntime\Models\DTO;

final class File extends DTO
{
    public FileFormat $fileFormat;

    public string $id;

    public string $name;
}
