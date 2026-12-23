<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PublicWhatsAppCarouselCardButtons;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class PublicWhatsAppCarouselCard extends DTO
{
    public string $body;

    public PublicWhatsAppCarouselUrlButton $button;

    public PublicWhatsAppCarouselCardButtons $buttons;

    #[Discriminator('type', ['DOCUMENT' => WhatsAppDocumentHeader::class, 'IMAGE' => WhatsAppImageHeader::class, 'TEXT' => WhatsAppTextHeader::class, 'VIDEO' => WhatsAppVideoHeader::class])]
    public WhatsAppDocumentHeader|WhatsAppImageHeader|WhatsAppTextHeader|WhatsAppVideoHeader $header;
}
