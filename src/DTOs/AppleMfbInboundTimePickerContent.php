<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AppleMfbInboundTimePickerContentType;
use \SDKRuntime\Attributes\{Format, Length};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundTimePickerContent extends DTO
{
    public AppleMfbInboundTimePickerContentType $type;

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
