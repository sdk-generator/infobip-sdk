<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class DeleteTrustedNumbersRequest extends DTO
{
    #[Required, Length(min: 1, max: 1000)]
    public Strings $phoneNumbers;
}
