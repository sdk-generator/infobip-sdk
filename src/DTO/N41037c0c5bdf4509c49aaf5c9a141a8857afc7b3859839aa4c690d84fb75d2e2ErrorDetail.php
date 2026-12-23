<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2ErrorDetailPayload;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2ErrorDetail extends DTO
{
    #[Required]
    public string $message;

    public N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2ErrorDetailPayload $payload;

    #[Required]
    public string $property;
}
