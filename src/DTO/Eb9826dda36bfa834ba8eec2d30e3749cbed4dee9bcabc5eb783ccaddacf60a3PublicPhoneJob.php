<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Eb9826dda36bfa834ba8eec2d30e3749cbed4dee9bcabc5eb783ccaddacf60a3PublicPhoneJob extends DTO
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
