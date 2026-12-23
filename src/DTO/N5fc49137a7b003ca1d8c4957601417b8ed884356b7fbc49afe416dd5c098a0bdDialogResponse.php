<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DialogState;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N5fc49137a7b003ca1d8c4957601417b8ed884356b7fbc49afe416dd5c098a0bdDialogResponse extends DTO
{
    public string $callsConfigurationId;

    public N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCall $childCall;

    public string $endTime;

    public string $establishTime;

    #[Length(max: 128)]
    public string $id;

    public N431fb79b0e816230968e14ba1e1c6fadb75cfde9cb3c381f4217b2777f48153fCall $parentCall;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Platform $platform;

    public string $startTime;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611DialogState $state;
}
