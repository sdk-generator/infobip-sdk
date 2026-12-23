<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InstagramDmOutboundRichCardContentButtons;
use \InfobipSDK\Enums\InstagramDmOutboundContentType;
use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;

final class InstagramDmOutboundRichCardContent extends DTO
{
    public InstagramDmOutboundContentType $type;

    #[Items(min: 0, max: 3)]
    public InstagramDmOutboundRichCardContentButtons $buttons;

    public InstagramDmDefaultAction $defaultAction;

    public string $imageUrl;

    #[Length(min: 0, max: 80)]
    public string $subtitle;

    #[Length(min: 0, max: 80)]
    public string $title;
}
