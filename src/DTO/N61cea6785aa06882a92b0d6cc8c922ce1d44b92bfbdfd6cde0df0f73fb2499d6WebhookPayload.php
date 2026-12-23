<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6WebhookPayloadAttachment;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6WebhookPayload extends DTO
{
    #[Required, Items(min: 0, max: 999)]
    public N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6WebhookPayloadAttachment $attachment;

    #[Required]
    public N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6WebhookPayloadAttachmentInfo $attachmentInfo;

    #[Required]
    public N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6DKIMCheck $dkimCheck;

    #[Required]
    public N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6Envelope $envelope;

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
