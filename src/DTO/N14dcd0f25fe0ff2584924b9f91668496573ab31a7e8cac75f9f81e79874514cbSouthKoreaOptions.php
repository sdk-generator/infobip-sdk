<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Length};
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbSouthKoreaOptions extends DTO
{
    #[Format('int32')]
    public int $resellerCode;

    #[Length(min: 0, max: 66)]
    public string $title;
}
