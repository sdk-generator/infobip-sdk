<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Length};
use \SDKRuntime\Models\DTO;

final class N267b6ecf9b18ace076c5287f2f55ab493690ff43a19cc6531a331c0c908f8fd5SouthKoreaOptions extends DTO
{
    #[Format('int32')]
    public int $resellerCode;

    #[Length(min: 0, max: 66)]
    public string $title;
}
