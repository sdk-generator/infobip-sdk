<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Length};
use \SDKRuntime\Models\DTO;

final class N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5SouthKoreaOptions extends DTO
{
    #[Format('int32')]
    public int $resellerCode;

    #[Length(min: 0, max: 66)]
    public string $title;
}
