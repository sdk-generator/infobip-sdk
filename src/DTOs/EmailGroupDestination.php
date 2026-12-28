<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EmailToDestinationArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmailGroupDestination extends DTO
{
    public EmailToDestinationArray $bcc;

    public EmailToDestinationArray $cc;

    public bool $preserveRecipients;

    public string $replyTo;

    #[Required]
    public EmailToDestinationArray $to;
}
