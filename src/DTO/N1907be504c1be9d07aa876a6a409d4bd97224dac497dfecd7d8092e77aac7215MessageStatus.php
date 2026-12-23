<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aIpCoreGeneralStatus;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215MessageStatus extends DTO
{
    public string $action;

    public string $description;

    #[Format('int32')]
    public int $groupId;

    public N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aIpCoreGeneralStatus $groupName;

    #[Format('int32')]
    public int $id;

    public string $name;
}
