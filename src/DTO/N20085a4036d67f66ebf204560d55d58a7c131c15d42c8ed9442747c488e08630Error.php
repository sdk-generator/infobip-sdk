<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Error extends DTO
{
    public string $description;

    #[Format('int32')]
    public int $groupId;

    public string $groupName;

    #[Format('int32')]
    public int $id;

    public string $name;

    public bool $permanent;
}
