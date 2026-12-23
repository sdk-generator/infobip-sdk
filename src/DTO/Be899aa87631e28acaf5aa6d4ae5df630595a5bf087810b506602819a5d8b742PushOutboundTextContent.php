<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushOutboundTextContent extends DTO
{
    #[Required]
    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushOutboundContentType $type;

    #[Length(min: 1, max: 4000)]
    public string $text;

    #[Length(min: 0, max: 50)]
    public string $title;
}
