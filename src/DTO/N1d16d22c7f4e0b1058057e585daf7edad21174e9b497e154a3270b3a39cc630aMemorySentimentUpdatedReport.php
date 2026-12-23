<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type4;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aMemorySentimentUpdatedReport extends DTO
{
    #[Required]
    public string $timestamp;

    #[Required]
    public Type4 $type;

    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aMemorySentimentUpdatedPayload $payload;
}
