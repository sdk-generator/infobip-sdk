<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiMessageCardOptionsHeightEnum;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CardMedia2 extends DTO
{
    #[Required]
    public CardResourceSchema $file;

    #[Required]
    public MessagesApiMessageCardOptionsHeightEnum $height;

    public Resource $thumbnail;
}
