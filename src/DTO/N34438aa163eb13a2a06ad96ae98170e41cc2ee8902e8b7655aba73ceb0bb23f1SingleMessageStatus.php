<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1SingleMessageStatus extends DTO
{
    #[Required]
    public string $description;

    #[Required, Format('int32')]
    public int $groupId;

    #[Required]
    public string $groupName;

    #[Required, Format('int32')]
    public int $id;

    #[Required]
    public string $name;
}
