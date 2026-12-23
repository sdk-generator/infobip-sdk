<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edInternalType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edArticleLinkDetailResponse extends DTO
{
    #[Required]
    public string $id;

    #[Required]
    public string $name;

    #[Required]
    public N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edInternalType $type;
}
