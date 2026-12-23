<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2InteractiveRowContent extends DTO
{
    #[Length(min: 0, max: 72)]
    public string $description;

    #[Required, Length(min: 1, max: 200)]
    public string $id;

    #[Required, Length(min: 1, max: 24)]
    public string $title;
}
