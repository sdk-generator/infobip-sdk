<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class CountryLimitRequest extends DTO
{
    #[Required]
    public string $countryCode;

    #[Required, Format('int32')]
    public int $messageCountLimit;
}
