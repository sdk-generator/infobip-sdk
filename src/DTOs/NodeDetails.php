<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NodeDetailsMetadata;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class NodeDetails extends DTO
{
    #[Format('int32')]
    public int $endCharIdx;

    #[Required]
    public string $id;

    public NodeDetailsMetadata $metadata;

    #[Format('int32')]
    public int $startCharIdx;

    #[Required]
    public string $text;
}
