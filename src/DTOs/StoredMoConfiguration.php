<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\StoredMoConfiguration\OtherActionsDetails;
use \SDKRuntime\Attributes\{Discriminator, Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class StoredMoConfiguration extends DTO
{
    #[Discriminator('type', ['FORWARD_TO_EXTERNAL_INTEGRATION' => ForwardToExternalIntegrationAction::class, 'HTTP_FORWARD' => HttpForwardAction::class, 'MAIL_FORWARD' => MailForwardAction::class, 'NO_ACTION' => NoAction::class, 'PULL' => PullAction::class, 'SMPP_FORWARD' => SmppForwardAction::class]), Required]
    public ForwardToExternalIntegrationAction|HttpForwardAction|MailForwardAction|NoAction|PullAction|SmppForwardAction $action;

    #[Length(min: 0, max: 255)]
    public string $applicationId;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required, Length(min: 1)]
    public string $key;

    #[Length(min: 0, max: 50)]
    public string $keyword;

    #[ResponseOnly]
    public Strings $otherActions;

    #[ResponseOnly]
    public OtherActionsDetails $otherActionsDetails;

    public UseConversation $useConversation;
}
