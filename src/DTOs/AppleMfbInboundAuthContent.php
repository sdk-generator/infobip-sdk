<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post\Context;
use \InfobipSDK\Enums\AppleMfbInboundAuthContentType;
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundAuthContent extends DTO
{
    #[Required]
    public AppleMfbInboundAuthContentType $type;

    #[Required]
    public bool $authenticated;

    public string $authenticationCode;

    #[Required]
    public Context $context;

    #[Format('int32')]
    public int $errorCode;

    #[Required, Length(min: 1)]
    public string $requestIdentifier;
}
