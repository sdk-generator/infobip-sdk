<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class WhatsappSystemReportsSystemEventResponse extends DTO
{
    public WhatsappSystemReportsSystemEventResponseContent $content;

    public string $createdAt;

    public string $from;
}
