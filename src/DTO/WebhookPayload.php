<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\WebhookPayloadAttachment;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class WebhookPayload extends DTO
{
    #[Required, Items(min: 0, max: 999)]
    public WebhookPayloadAttachment $attachment;

    #[Required]
    public WebhookPayloadAttachmentInfo $attachmentInfo;

    #[Required]
    public DKIMCheck $dkimCheck;

    #[Required]
    public Envelope $envelope;

    #[Required]
    public string $from;

    #[Required]
    public string $html;

    #[Required]
    public string $id;

    #[Required]
    public string $senderIp;

    #[Required]
    public string $spfCheck;

    #[Required]
    public string $subject;

    #[Required]
    public string $text;

    #[Required]
    public string $to;
}
