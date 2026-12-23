<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{EmailMessageDestinations, EmailMessagePlaceholdersMasking};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class EmailMessage extends DTO
{
    #[Required]
    public EmailMessageContent $content;

    #[Required, Items(min: 1)]
    public EmailMessageDestinations $destinations;

    public EmailIps $ips;

    public EmailMessageOptions $options;

    public EmailMessagePlaceholdersMasking $placeholdersMasking;

    public string $sender;

    public EmailStorage $storage;

    public Webhooks4 $webhooks;
}
