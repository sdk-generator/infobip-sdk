<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SmsMessageArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SmsRequestEnvelope extends DTO
{
    #[Required, Length(min: 1)]
    public SmsMessageArray $messages;

    public SmsMessageRequestOptions $options;
}
