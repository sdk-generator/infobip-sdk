<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Email\Resource2\Validations\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BulkResponse extends DTO
{
    #[Required]
    public string $validationRequestId;
}
