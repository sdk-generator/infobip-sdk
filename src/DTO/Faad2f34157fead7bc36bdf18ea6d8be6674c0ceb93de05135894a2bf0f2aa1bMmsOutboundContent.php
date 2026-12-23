<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMmsOutboundContentMessageSegments;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMmsOutboundContent extends DTO
{
    #[Required, Items(min: 1)]
    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bMmsOutboundContentMessageSegments $messageSegments;

    #[Length(min: 0, max: 66)]
    public string $title;
}
