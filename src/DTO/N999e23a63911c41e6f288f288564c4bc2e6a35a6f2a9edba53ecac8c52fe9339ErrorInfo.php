<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N999e23a63911c41e6f288f288564c4bc2e6a35a6f2a9edba53ecac8c52fe9339ErrorInfo extends DTO
{
    #[Required]
    public int $cloud;

    #[Required]
    public int $expired;

    #[Required]
    public int $registration;
}
