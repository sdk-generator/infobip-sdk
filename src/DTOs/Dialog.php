<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\DialogState;
use \SDKRuntime\Models\DTO;

final class Dialog extends DTO
{
    public string $applicationId;

    public string $callsConfigurationId;

    public Call $childCall;

    public string $endTime;

    public string $entityId;

    public string $establishTime;

    public string $id;

    public Call $parentCall;

    public string $startTime;

    public DialogState $state;
}
