<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\InternalType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ArticleLinkDetailResponse extends DTO
{
    #[Required]
    public string $id;

    #[Required]
    public string $name;

    #[Required]
    public InternalType $type;
}
