<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Rcs\Resource1\Senders\BySender\Templates\Post;

use \InfobipSDK\DTOs\{CardResourceSchema, Resource};
use \InfobipSDK\Enums\OttHeight;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CardMedia extends DTO
{
    #[Required]
    public CardResourceSchema $file;

    #[Required]
    public OttHeight $height;

    public Resource $thumbnail;
}
