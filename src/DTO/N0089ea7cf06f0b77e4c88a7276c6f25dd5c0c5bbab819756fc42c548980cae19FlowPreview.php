<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N0089ea7cf06f0b77e4c88a7276c6f25dd5c0c5bbab819756fc42c548980cae19FlowPreview extends DTO
{
    #[Required]
    public string $expiresAt;

    #[Required, Length(min: 1)]
    public string $previewUrl;
}
