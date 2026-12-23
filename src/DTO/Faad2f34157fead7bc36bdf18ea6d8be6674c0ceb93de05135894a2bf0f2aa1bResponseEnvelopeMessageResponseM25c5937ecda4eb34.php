<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bResponseEnvelopeMessageResponseMe649334834f7cde9;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bResponseEnvelopeMessageResponseM25c5937ecda4eb34 extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bResponseEnvelopeMessageResponseMe649334834f7cde9 $messages;
}
