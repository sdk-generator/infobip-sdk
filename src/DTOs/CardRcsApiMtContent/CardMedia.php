<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\CardRcsApiMtContent;

use \InfobipSDK\DTOs\{CardResourceSchema, Resource};
use \InfobipSDK\Enums\CardMediaHeight;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CardMedia extends DTO
{
    #[Required]
    public CardResourceSchema $file;

    #[Required]
    public CardMediaHeight $height;

    public Resource $thumbnail;
}
