<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError404Resources,
    N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError404Violations
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError404 extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $description;

    #[Required]
    public string $errorCode;

    #[Required]
    public N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError404Resources $resources;

    #[Required]
    public N1e177a7c00f43fb0cfaf8876573312572061d384022066ddec32b06770199719APIError404Violations $violations;
}
