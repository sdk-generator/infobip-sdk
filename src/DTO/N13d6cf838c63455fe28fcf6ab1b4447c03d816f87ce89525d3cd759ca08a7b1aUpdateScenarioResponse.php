<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aScript;
use \SDKRuntime\Models\DTO;

final class N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aUpdateScenarioResponse extends DTO
{
    public string $createTime;

    public string $description;

    public string $id;

    public string $lastUsageDate;

    public string $name;

    public string $notifyContentType;

    public string $notifyUrl;

    public bool $record;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aScript $script;

    public string $updateTime;
}
