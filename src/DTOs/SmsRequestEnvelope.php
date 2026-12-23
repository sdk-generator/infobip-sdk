<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SmsRequestEnvelopeMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class SmsRequestEnvelope extends DTO
{
    #[Required, Items(min: 1)]
    public SmsRequestEnvelopeMessages $messages;

    public SmsMessageRequestOptions $options;
}
