<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \InfobipSDK\Collections\N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsMessageDestinations;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsMessage extends DTO
{
    #[Required]
    public stdClass $content;

    #[Required, Items(min: 1)]
    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsMessageDestinations $destinations;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsMessageOptions $options;

    public string $sender;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Webhooks $webhooks;
}
