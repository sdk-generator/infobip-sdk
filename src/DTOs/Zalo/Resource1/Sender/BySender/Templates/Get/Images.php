<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Zalo\Resource1\Sender\BySender\Templates\Get;

use \InfobipSDK\Collections\Zalo\Resource1\Sender\BySender\Templates\Get\AttachmentArray;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Images extends DTO
{
    #[Length(min: 1, max: 3)]
    public AttachmentArray $items;
}
