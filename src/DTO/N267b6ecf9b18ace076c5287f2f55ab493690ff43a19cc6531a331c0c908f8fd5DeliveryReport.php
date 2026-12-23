<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5DeliveryReport extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public string $doneAt;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5MessageError $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5Platform $platform;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5MessageStatus $status;

    public string $to;
}
