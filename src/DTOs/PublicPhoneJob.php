<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class PublicPhoneJob extends DTO
{
    #[Required]
    public string $jobName;

    #[Required, Format('int32')]
    public int $phoneNumbersNeedingAttention;

    #[Required, Format('int32')]
    public int $phoneNumbersPending;

    #[Required, Format('int32')]
    public int $phoneNumbersRegistered;
}
