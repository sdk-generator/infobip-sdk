<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N2a53d681c9399f766b0cfff54e0469d04419b36fc1603e6db03e69cc8ad55f34QueryAiAssistantApiResponse extends DTO
{
    public N2a53d681c9399f766b0cfff54e0469d04419b36fc1603e6db03e69cc8ad55f34QueryAiAssistantApiResponseContext $context;

    #[Required]
    public string $response;
}
