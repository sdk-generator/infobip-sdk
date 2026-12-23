<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LogStatus extends DTO
{
    #[ResponseOnly]
    public string $action;

    #[ResponseOnly]
    public string $description;

    #[ResponseOnly]
    public int $groupId;

    #[ResponseOnly]
    public string $groupName;

    #[ResponseOnly]
    public int $id;

    #[ResponseOnly]
    public string $name;
}
