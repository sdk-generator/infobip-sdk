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

    #[Discriminator('type', ['DATA_EXCHANGE' => MessagesApiMessageFlowDataExchangeAction::class, 'NAVIGATE' => MessagesApiMessageFlowNavigateAction::class])]
    public MessagesApiMessageFlowDataExchangeAction|MessagesApiMessageFlowNavigateAction $action;

    #[Length(min: 1)]
    public string $buttonText;

    #[Length(min: 1)]
    public string $id;

    public MessagesApiMessageFlowMode $mode;

    #[Length(min: 1)]
    public string $text;

    #[Length(min: 1)]
    public string $token;
}
