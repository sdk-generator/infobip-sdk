<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InstagramDmOutboundRichCardContent\Buttons;
use \InfobipSDK\Enums\InstagramDmOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InstagramDmOutboundRichCardContent extends DTO
{
    public InstagramDmOutboundContentType $type;

    #[Length(min: 0, max: 3)]
    public Buttons $buttons;

    public InstagramDmDefaultAction $defaultAction;

    public string $imageUrl;

    #[Length(min: 0, max: 80)]
    public string $subtitle;

    #[Required, Length(min: 0, max: 80)]
    public string $title;
}
