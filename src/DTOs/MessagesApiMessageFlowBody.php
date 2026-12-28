<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{MessagesApiMessageBodyType, MessagesApiMessageFlowMode};
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiMessageFlowBody extends DTO
{
    #[Required]
    public MessagesApiMessageBodyType $type;

    #[Discriminator('type', ['DATA_EXCHANGE' => MessagesApiMessageFlowDataExchangeAction::class, 'NAVIGATE' => MessagesApiMessageFlowNavigateAction::class]), Required]
    public MessagesApiMessageFlowDataExchangeAction|MessagesApiMessageFlowNavigateAction $action;

    #[Required, Length(min: 1)]
    public string $buttonText;

    #[Required, Length(min: 1)]
    public string $id;

    public MessagesApiMessageFlowMode $mode;

    #[Required, Length(min: 1)]
    public string $text;

    #[Required, Length(min: 1)]
    public string $token;
}
