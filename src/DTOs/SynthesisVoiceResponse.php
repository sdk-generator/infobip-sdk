<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SynthesisVoiceResponse extends DTO
{
    public bool $default;

    public string $gender;

    public bool $isDefault;

    public bool $isNeural;

    public string $name;

    public bool $neural;

    public bool $ssmlSupported;

    public string $supplier;
}
