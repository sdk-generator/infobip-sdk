<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiTemplateFlowButtonData;
use \InfobipSDK\Enums\MessagesApiTemplateButtonType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiTemplateFlowButton extends DTO
{
    #[Required]
    public MessagesApiTemplateButtonType $type;

    public MessagesApiTemplateFlowButtonData $data;

    #[Length(min: 0, max: 3000)]
    public string $token;
}
