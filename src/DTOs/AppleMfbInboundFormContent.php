<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbInboundFormContent\Selections;
use \InfobipSDK\DTOs\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post\Context;
use \InfobipSDK\Enums\AppleMfbInboundAuthContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundFormContent extends DTO
{
    #[Required]
    public AppleMfbInboundAuthContentType $type;

    #[Required]
    public Context $context;

    public bool $privateForm;

    #[Required, Length(min: 1)]
    public string $requestIdentifier;

    #[Required, Length(min: 1, max: 2147483647)]
    public Selections $selections;
}
