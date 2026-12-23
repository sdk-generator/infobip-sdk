<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class Eb9826dda36bfa834ba8eec2d30e3749cbed4dee9bcabc5eb783ccaddacf60a3PublicRegisterPhoneNumbersRequest extends DTO
{
    #[Required]
    public string $jobName;

    #[Required, Items(min: 1, max: 100)]
    public Strings $phoneNumbers;
}
