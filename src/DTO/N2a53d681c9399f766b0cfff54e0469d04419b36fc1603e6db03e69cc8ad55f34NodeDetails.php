<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N2a53d681c9399f766b0cfff54e0469d04419b36fc1603e6db03e69cc8ad55f34NodeDetailsMetadata;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N2a53d681c9399f766b0cfff54e0469d04419b36fc1603e6db03e69cc8ad55f34NodeDetails extends DTO
{
    #[Format('int32')]
    public int $endCharIdx;

    #[Required]
    public string $id;

    public N2a53d681c9399f766b0cfff54e0469d04419b36fc1603e6db03e69cc8ad55f34NodeDetailsMetadata $metadata;

    #[Format('int32')]
    public int $startCharIdx;

    #[Required]
    public string $text;
}
