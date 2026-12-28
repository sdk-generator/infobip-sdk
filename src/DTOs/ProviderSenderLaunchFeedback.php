<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ProviderSenderLaunchRejectionErrorArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ProviderSenderLaunchFeedback extends DTO
{
    #[Required, Length(min: 1, max: 20)]
    public ProviderSenderLaunchRejectionErrorArray $errors;

    public string $externalRequirementKey;

    public string $requirementKey;
}
