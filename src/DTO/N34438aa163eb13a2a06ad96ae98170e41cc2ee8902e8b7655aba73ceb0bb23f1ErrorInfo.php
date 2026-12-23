<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1ErrorInfo extends DTO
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
