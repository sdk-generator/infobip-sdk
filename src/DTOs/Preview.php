<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Preview extends DTO
{
    #[Format('int32')]
    public int $charactersRemaining;

    public LanguageConfiguration $configuration;

    #[Format('int32')]
    public int $messageCount;

    public string $textPreview;
}
