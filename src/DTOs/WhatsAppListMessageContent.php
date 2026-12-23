<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhatsAppListMessageContentSections;
use \InfobipSDK\Enums\WhatsAppMessageContentType;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class WhatsAppListMessageContent extends DTO
{
    public WhatsAppMessageContentType $type;

    public string $body;

    public string $button;

    public string $footer;

    #[Discriminator('type', ['DOCUMENT' => WhatsAppDocumentHeader::class, 'IMAGE' => WhatsAppImageHeader::class, 'TEXT' => WhatsAppTextHeader::class, 'VIDEO' => WhatsAppVideoHeader::class])]
    public WhatsAppDocumentHeader|WhatsAppImageHeader|WhatsAppTextHeader|WhatsAppVideoHeader $header;

    public WhatsAppListMessageContentSections $sections;
}
