<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{EmailGroupDestinationBcc, EmailGroupDestinationCc, EmailGroupDestinationTo};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmailGroupDestination extends DTO
{
    public EmailGroupDestinationBcc $bcc;

    public EmailGroupDestinationCc $cc;

    public bool $preserveRecipients;

    public string $replyTo;

    #[Required]
    public EmailGroupDestinationTo $to;
}
