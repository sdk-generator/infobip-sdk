<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateMultiProductButtonSection extends DTO
{
    #[Required, Length(min: 1)]
    public Strings $productIds;

    #[Required, Length(min: 0, max: 24)]
    public string $title;
}
