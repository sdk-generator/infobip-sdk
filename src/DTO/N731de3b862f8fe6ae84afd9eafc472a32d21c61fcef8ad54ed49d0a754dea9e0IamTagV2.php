<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class N731de3b862f8fe6ae84afd9eafc472a32d21c61fcef8ad54ed49d0a754dea9e0IamTagV2 extends DTO
{
    #[ResponseOnly]
    public string $createdAt;

    #[Length(min: 0, max: 2048)]
    public string $description;

    #[ResponseOnly]
    public int $id;

    #[ResponseOnly]
    public string $modifiedAt;

    public string $name;
}
