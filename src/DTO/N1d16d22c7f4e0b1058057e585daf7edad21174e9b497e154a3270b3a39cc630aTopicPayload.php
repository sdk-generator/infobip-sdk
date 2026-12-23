<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aTopicPayload extends DTO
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
