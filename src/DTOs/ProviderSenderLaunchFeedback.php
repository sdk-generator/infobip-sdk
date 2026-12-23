<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ProviderSenderLaunchFeedbackErrors;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class ProviderSenderLaunchFeedback extends DTO
{
    #[Required, Items(min: 1, max: 20)]
    public ProviderSenderLaunchFeedbackErrors $errors;

    public string $externalRequirementKey;

    public string $requirementKey;
}
