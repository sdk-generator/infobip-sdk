<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Email\Resource3\Send\Post;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class SingleMessageStatus extends DTO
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
