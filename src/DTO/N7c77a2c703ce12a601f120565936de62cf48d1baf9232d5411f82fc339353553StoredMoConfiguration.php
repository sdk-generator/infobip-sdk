<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553StoredMoConfigurationOtherActionsDetails, Strings
};
use \SDKRuntime\Attributes\{Discriminator, Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553StoredMoConfiguration extends DTO
{
    #[Discriminator('type', ['FORWARD_TO_EXTERNAL_INTEGRATION' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ForwardToExternalIntegrationAction::class, 'HTTP_FORWARD' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553HttpForwardAction::class, 'MAIL_FORWARD' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MailForwardAction::class, 'NO_ACTION' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NoAction::class, 'PULL' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553PullAction::class, 'SMPP_FORWARD' => N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553SmppForwardAction::class]), Required]
    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ForwardToExternalIntegrationAction|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553HttpForwardAction|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MailForwardAction|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NoAction|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553PullAction|N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553SmppForwardAction $action;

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
    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553StoredMoConfigurationOtherActionsDetails $otherActionsDetails;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553UseConversation $useConversation;
}
