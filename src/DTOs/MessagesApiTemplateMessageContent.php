<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiTemplateMessageContent\Buttons;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateMessageContent extends DTO
{
    #[Discriminator('type', ['CAROUSEL' => MessagesApiTemplateCarouselBody::class, 'TEXT' => MessagesApiTemplateTextBody::class])]
    public MessagesApiTemplateCarouselBody|MessagesApiTemplateTextBody $body;

    public Buttons $buttons;

    public string $expirationTime;

    #[Discriminator('type', ['DOCUMENT' => MessagesApiTemplateDocumentHeader::class, 'IMAGE' => MessagesApiTemplateImageHeader::class, 'LOCATION' => MessagesApiTemplateLocationHeader::class, 'TEXT' => MessagesApiTemplateTextHeader::class, 'VIDEO' => MessagesApiTemplateVideoHeader::class])]
    public MessagesApiTemplateDocumentHeader|MessagesApiTemplateImageHeader|MessagesApiTemplateLocationHeader|MessagesApiTemplateTextHeader|MessagesApiTemplateVideoHeader $header;
}
