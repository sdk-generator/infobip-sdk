<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fResponseEnvelopeMessageResponseafea7cc7e4edc7b2;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fResponseEnvelopeMessageResponsea432a1a9180a763e extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fResponseEnvelopeMessageResponseafea7cc7e4edc7b2 $messages;
}
