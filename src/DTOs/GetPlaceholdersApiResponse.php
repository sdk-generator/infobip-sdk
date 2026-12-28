<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{TtsPlaceholderSayAsApiModel, TtsPlaceholderTypeApiModel};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class GetPlaceholdersApiResponse extends DTO
{
    #[Format('int32')]
    public int $placeholderPaddingSize;

    public string $placeholderValue;

    public bool $requiresSSML;

    public TtsPlaceholderSayAsApiModel $sayAs;

    public TtsPlaceholderTypeApiModel $type;
}
