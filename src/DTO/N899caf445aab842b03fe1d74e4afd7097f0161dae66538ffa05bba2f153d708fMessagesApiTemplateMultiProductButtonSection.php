<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiTemplateMultiProductButtonSection extends DTO
{
    #[Required, Items(min: 1)]
    public Strings $productIds;

    #[Required, Length(min: 0, max: 24)]
    public string $title;
}
