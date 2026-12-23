<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmMessageDestinations;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmMessage extends DTO
{
    #[Discriminator('type', ['CAROUSEL' => N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmOutboundCarouselContent::class, 'IMAGE' => N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmOutboundImageContent::class, 'RICH_CARD' => N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmOutboundRichCardContent::class, 'TEXT' => N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmOutboundTextContent::class]), Required]
    public N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmOutboundCarouselContent|N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmOutboundImageContent|N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmOutboundRichCardContent|N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmOutboundTextContent $content;

    #[Required]
    public N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmMessageDestinations $destinations;

    public N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181DefaultMessageOptions $options;

    #[Required]
    public string $sender;

    public N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181Webhooks $webhooks;
}
