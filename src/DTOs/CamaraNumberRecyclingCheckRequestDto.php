<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CamaraNumberRecyclingCheckRequestDto extends DTO
{
    #[Required]
    public string $phoneNumber;

    #[Required]
    public string $specifiedDate;
}
