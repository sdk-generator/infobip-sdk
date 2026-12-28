<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\FacebookOutboundContentType;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class FacebookOutboundCommentContent extends DTO
{
    #[Required]
    public FacebookOutboundContentType $type;

    #[Discriminator('type', ['AUDIO' => FacebookBodyAudioContent::class, 'DOCUMENT' => FacebookBodyDocumentContent::class, 'IMAGE' => FacebookBodyImageContent::class, 'LOCATION' => FacebookBodyLocationContent::class, 'SENDER_ACTION' => FacebookBodySenderActionContent::class, 'TEMPLATE' => FacebookBodyTemplateContent::class, 'TEXT' => FacebookBodyTextContent::class, 'VIDEO' => FacebookBodyVideoContent::class]), Required]
    public FacebookBodyAudioContent|FacebookBodyDocumentContent|FacebookBodyImageContent|FacebookBodyLocationContent|FacebookBodySenderActionContent|FacebookBodyTemplateContent|FacebookBodyTextContent|FacebookBodyVideoContent $content;
}
