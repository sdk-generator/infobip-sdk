<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Script;
use \SDKRuntime\Models\DTO;

final class UpdateScenarioResponse extends DTO
{
    public string $createTime;

    public string $description;

    public string $id;

    public string $lastUsageDate;

    public string $name;

    public string $notifyContentType;

    public string $notifyUrl;

    public bool $record;

    public Script $script;

    public string $updateTime;
}
