<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushStatusResponse extends DTO
{
    public string $description;

    #[Required]
    public int $groupId;

    #[Required]
    public string $groupName;

    #[Required]
    public int $id;

    #[Required]
    public string $name;
}
