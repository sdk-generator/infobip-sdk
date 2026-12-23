<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1EmailToDestination extends DTO
{
    #[Required]
    public string $destination;

    #[Length(min: 0, max: 200)]
    public string $messageId;

    public string $placeholders;
}
