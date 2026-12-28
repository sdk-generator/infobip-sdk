<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\CustomTemplate;

use \InfobipSDK\Collections\Logo\AttachmentArray;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Images extends DTO
{
    #[Length(min: 1, max: 3)]
    public AttachmentArray $items;
}
