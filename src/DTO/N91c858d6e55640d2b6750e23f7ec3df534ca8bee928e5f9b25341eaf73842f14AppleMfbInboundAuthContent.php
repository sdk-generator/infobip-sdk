<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14AppleMfbInboundMessageContentType;
use \SDKRuntime\Attributes\{Format, Length};
use \SDKRuntime\Models\DTO;

final class N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14AppleMfbInboundAuthContent extends DTO
{
    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14AppleMfbInboundMessageContentType $type;

    public bool $authenticated;

    public string $authenticationCode;

    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14Context $context;

    #[Format('int32')]
    public int $errorCode;

    #[Length(min: 1)]
    public string $requestIdentifier;
}
