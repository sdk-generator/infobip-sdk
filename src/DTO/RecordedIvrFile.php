<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class RecordedIvrFile extends DTO
{
    public string $from;

    public string $groupId;

    public string $messageId;

    public string $recordedAt;

    public string $scenarioId;

    public string $to;

    public string $url;
}
