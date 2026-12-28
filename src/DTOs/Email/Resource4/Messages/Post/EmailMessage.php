<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Email\Resource4\Messages\Post;

use \InfobipSDK\Collections\{EmailGroupDestinationArray, PlaceholderMaskingArray};
use \InfobipSDK\DTOs\{EmailIps, EmailMessageContent, EmailMessageOptions, EmailStorage};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class EmailMessage extends DTO
{
    #[Required]
    public EmailMessageContent $content;

    #[Required, Length(min: 1)]
    public EmailGroupDestinationArray $destinations;

    public EmailIps $ips;

    public EmailMessageOptions $options;

    public PlaceholderMaskingArray $placeholdersMasking;

    public string $sender;

    public EmailStorage $storage;

    public Webhooks $webhooks;
}
