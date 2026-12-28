<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Email\Resource1\Templates\Post\AttachmentArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EmailTemplate extends DTO
{
    public AttachmentArray $attachments;

    public string $createdAt;

    public string $from;

    #[Required]
    public string $html;

    #[Required]
    public int $id;

    public string $imagePreviewUrl;

    #[Required]
    public bool $isHtmlEditable;

    public string $landingPageId;

    public string $name;

    public string $preheader;

    public string $replyTo;

    public string $subject;

    public string $updatedAt;
}
