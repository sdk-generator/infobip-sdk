<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\InboundDlrChannel;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiDeliveryResult extends DTO
{
    #[Required]
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    #[Required]
    public InboundDlrChannel $channel;

    public MessagesApiContact $contact;

    #[Required]
    public string $destination;

    public string $deviceDetails;

    #[Required]
    public string $doneAt;

    #[Required]
    public MessagesApiDeliveryError $error;

    #[Required]
    public string $event;

    #[Format('int32')]
    public int $mccMnc;

    #[Required, Format('int32')]
    public int $messageCount;

    #[Required]
    public string $messageId;

    #[Format('int32')]
    public int $networkId;

    public Platform $platform;

    #[Required]
    public string $sender;

    #[Required]
    public string $sentAt;

    #[Required]
    public MessagesApiDeliveryStatus $status;
}
