<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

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

    public Platform2 $platform;

    public string $startTime;

    public PublicDialogState $state;
}
