<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AttachmentLinkedArticleResponse extends DTO
{
    #[Required]
    public string $articleId;
}
