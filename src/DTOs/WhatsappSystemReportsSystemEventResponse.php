<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\WhatsappSystemReportsSystemEventResponse\Content;
use \SDKRuntime\Models\DTO;

final class WhatsappSystemReportsSystemEventResponse extends DTO
{
    public Content $content;

    public string $createdAt;

    public string $from;
}
