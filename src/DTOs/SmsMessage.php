<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Collections\SmsMessageDestinations;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class SmsMessage extends DTO
{
    #[Required]
    public stdClass $content;

    #[Required, Items(min: 1)]
    public SmsMessageDestinations $destinations;

    public SmsMessageOptions $options;

    public string $sender;

    public Webhooks2 $webhooks;
}
