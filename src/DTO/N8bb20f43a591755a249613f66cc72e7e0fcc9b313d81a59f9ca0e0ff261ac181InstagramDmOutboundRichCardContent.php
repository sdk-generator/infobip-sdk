<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmOutboundRichCardContentButtons;
use \InfobipSDK\Enums\N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmOutboundContentType;
use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;

final class N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmOutboundRichCardContent extends DTO
{
    public N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmOutboundContentType $type;

    #[Items(min: 0, max: 3)]
    public N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmOutboundRichCardContentButtons $buttons;

    public N8bb20f43a591755a249613f66cc72e7e0fcc9b313d81a59f9ca0e0ff261ac181InstagramDmDefaultAction $defaultAction;

    public string $imageUrl;

    #[Length(min: 0, max: 80)]
    public string $subtitle;

    #[Length(min: 0, max: 80)]
    public string $title;
}
