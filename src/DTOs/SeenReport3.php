<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SeenReport3 extends DTO
{
    public Contact5 $contact;

    public string $from;

    public string $messageId;

    public string $seenAt;

    public string $sendAt;

    public string $to;
}
