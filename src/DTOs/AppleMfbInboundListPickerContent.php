<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ListPickerSelectedItemArray;
use \InfobipSDK\DTOs\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post\Context;
use \InfobipSDK\Enums\AppleMfbInboundAuthContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundListPickerContent extends DTO
{
    #[Required]
    public AppleMfbInboundAuthContentType $type;

    #[Required]
    public Context $context;

    #[Required]
    public ListPickerSelectedItemArray $listPickerSelectedItems;

    #[Required, Length(min: 1)]
    public string $requestIdentifier;
}
