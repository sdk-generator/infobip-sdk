<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TopicPayload extends DTO
{
    #[Required]
    public string $category;

    #[Required]
    public string $outcome;

    #[Required]
    public string $outcomeReason;

    #[Required]
    public string $subcategory;

    #[Required]
    public string $topic;
}
