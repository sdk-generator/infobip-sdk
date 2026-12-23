<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\ApiSuppressionType;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class DeleteSuppression extends DTO
{
    #[Required]
    public string $domainName;

    #[Required, Items(min: 1, max: 1000)]
    public Strings $emailAddress;

    #[Required]
    public ApiSuppressionType $type;
}
