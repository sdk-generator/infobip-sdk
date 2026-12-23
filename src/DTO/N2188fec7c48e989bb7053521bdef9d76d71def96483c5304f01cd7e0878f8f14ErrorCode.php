<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14ErrorCode extends DTO
{
    public string $description;

    #[Format('int32')]
    public int $id;

    public string $name;
}
