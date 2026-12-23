<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TopicApiResponse extends DTO
{
    #[Required]
    public string $outcome;

    #[Required]
    public string $outcomeReason;

    #[Required]
    public string $topic;
}
