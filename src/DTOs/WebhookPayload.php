<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WebhookPayload\Attachment;
use \InfobipSDK\DTOs\WebhookPayload\AttachmentInfo;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WebhookPayload extends DTO
{
    #[Required, Length(min: 0, max: 999)]
    public Attachment $attachment;

    #[Required]
    public AttachmentInfo $attachmentInfo;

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
