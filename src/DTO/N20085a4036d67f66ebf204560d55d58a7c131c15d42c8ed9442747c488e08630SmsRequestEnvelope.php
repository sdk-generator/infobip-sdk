<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsRequestEnvelopeMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsRequestEnvelope extends DTO
{
    #[Required, Items(min: 1)]
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsRequestEnvelopeMessages $messages;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsMessageRequestOptions $options;
}
