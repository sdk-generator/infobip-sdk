<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\ApiAddSuppressionType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AddSuppression extends DTO
{
    #[Required]
    public string $domainName;

    #[Required, Length(min: 1, max: 1000)]
    public Strings $emailAddress;

    #[Required]
    public ApiAddSuppressionType $type;
}
