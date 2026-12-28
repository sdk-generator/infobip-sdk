<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LineItemArray;
use \InfobipSDK\DTOs\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post\Context;
use \InfobipSDK\Enums\AppleMfbInboundAuthContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundPayResponseContent extends DTO
{
    #[Required]
    public AppleMfbInboundAuthContentType $type;

    #[Required]
    public Context $context;

    #[Required]
    public LineItemArray $lineItems;

    #[Required]
    public bool $paid;

    #[Required, Length(min: 1)]
    public string $requestIdentifier;

    #[Required]
    public LineItem $total;
}
