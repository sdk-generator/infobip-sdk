<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post\Context;
use \InfobipSDK\Enums\AppleMfbInboundAuthContentType;
use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundTimePickerContent extends DTO
{
    #[Required]
    public AppleMfbInboundAuthContentType $type;

    #[Required]
    public Context $context;

    #[Required, Length(min: 1)]
    public string $requestIdentifier;

    #[Required, Format('int32')]
    public int $selectedDuration;

    #[Required]
    public string $selectedTime;

    #[Required]
    public string $selectedTimeslotIdentifier;

    #[Format('int32')]
    public int $timezoneOffset;
}
