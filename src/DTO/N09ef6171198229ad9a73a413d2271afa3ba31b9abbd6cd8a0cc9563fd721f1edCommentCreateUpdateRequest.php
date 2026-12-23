<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1edCommentCreateUpdateRequest extends DTO
{
    #[Required, Length(min: 0, max: 1000)]
    public string $content;
}
