<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aMessage extends DTO
{
    #[Required]
    public string $channel;

    public stdClass $content;

    #[Required]
    public string $conversationId;

    public string $createdAt;

    #[Required]
    public string $from;

    #[Required]
    public string $id;

    #[Required]
    public string $messageId;

    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aSocialContext $socialContext;

    #[Required]
    public string $to;

    public string $updatedAt;
}
