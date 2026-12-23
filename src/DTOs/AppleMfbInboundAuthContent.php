<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AppleMfbInboundAuthContentType;
use \SDKRuntime\Attributes\{Format, Length};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundAuthContent extends DTO
{
    public AppleMfbInboundAuthContentType $type;

    public bool $authenticated;

    public string $authenticationCode;

    public Context2 $context;

    #[Format('int32')]
    public int $errorCode;

    #[Length(min: 1)]
    public string $requestIdentifier;
}
