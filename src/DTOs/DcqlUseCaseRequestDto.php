<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Integers;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DcqlUseCaseRequestDto extends DTO
{
    #[Required]
    public Integers $carrierIds;

    #[Required]
    public string $nonce;
}
