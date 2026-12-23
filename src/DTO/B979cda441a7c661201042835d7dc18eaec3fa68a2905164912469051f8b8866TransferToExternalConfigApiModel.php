<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class B979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866TransferToExternalConfigApiModel extends DTO
{
    #[ResponseOnly]
    public string $createdAt;

    #[ResponseOnly]
    public string $tagName;

    public bool $transferToAnyNumberEnabled;

    #[ResponseOnly]
    public string $updatedAt;
}
