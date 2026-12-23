<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abUpdateFieldApiRequest extends DTO
{
    #[Required]
    public bool $isEnabled;

    public Strings $options;

    public string $regex;

    #[Required, Length(min: 0, max: 100)]
    public string $title;
}
