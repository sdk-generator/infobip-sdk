<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class TransferToExternalConfigApiModel extends DTO
{
    #[ResponseOnly]
    public string $createdAt;

    #[ResponseOnly]
    public string $tagName;

    public bool $transferToAnyNumberEnabled;

    #[ResponseOnly]
    public string $updatedAt;
}
