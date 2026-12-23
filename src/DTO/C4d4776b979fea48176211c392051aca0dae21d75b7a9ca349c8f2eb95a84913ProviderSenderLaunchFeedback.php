<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913ProviderSenderLaunchFeedbackErrors;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913ProviderSenderLaunchFeedback extends DTO
{
    #[Required, Items(min: 1, max: 20)]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913ProviderSenderLaunchFeedbackErrors $errors;

    public string $externalRequirementKey;

    public string $requirementKey;
}
