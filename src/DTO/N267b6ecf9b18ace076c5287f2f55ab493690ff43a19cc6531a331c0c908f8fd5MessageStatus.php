<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1aIpCoreGeneralStatus;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5MessageStatus extends DTO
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
