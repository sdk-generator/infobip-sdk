<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\MmsUnificationLogMmsOutboundContent\MmsOutboundContent;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class MmsUnificationLogMmsOutboundContent extends DTO
{
    public string $bulkId;

    public string $campaignReferenceId;

    public MmsOutboundContent $content;

    public string $destination;

    public string $doneAt;

    public MessageError $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Platform $platform;

    public MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public MessageStatus $status;

    public string $title;
}
