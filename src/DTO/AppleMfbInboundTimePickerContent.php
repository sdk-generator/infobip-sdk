<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\AppleMfbInboundMessageContentType;
use \SDKRuntime\Attributes\{Format, Length};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundTimePickerContent extends DTO
{
    public AppleMfbInboundMessageContentType $type;

    public Context2 $context;

    #[Length(min: 1)]
    public string $requestIdentifier;

    #[Format('int32')]
    public int $selectedDuration;

    public string $selectedTime;

    public string $selectedTimeslotIdentifier;

    #[Format('int32')]
    public int $timezoneOffset;
}
