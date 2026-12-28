<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Calls\Resource1\Bulks\Post\Platform;
use \InfobipSDK\Enums\PublicDialogState;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class DialogResponse extends DTO
{
    public string $callsConfigurationId;

    public Call $childCall;

    public string $endTime;

    public string $establishTime;

    #[Length(max: 128)]
    public string $id;

    public Call $parentCall;

    public Platform $platform;

    public string $startTime;

    public PublicDialogState $state;
}
