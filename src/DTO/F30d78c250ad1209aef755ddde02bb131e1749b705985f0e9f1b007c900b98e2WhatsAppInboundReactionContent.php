<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppInboundContentType,
    N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fReactionActionType
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppInboundReactionContent extends DTO
{
    #[Required]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppInboundContentType $type;

    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fReactionActionType $action;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2Context $context;

    public string $emoji;
}
