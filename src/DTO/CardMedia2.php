<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Height3;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CardMedia2 extends DTO
{
    #[Required]
    public CardResourceSchema $file;

    #[Required]
    public Height3 $height;

    public Resource $thumbnail;
}
