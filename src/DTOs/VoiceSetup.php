<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\VoiceChannel;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class VoiceSetup extends DTO
{
    #[Discriminator('type', ['FORWARD_TO_CALL_ROUTING' => ForwardToCallRoutingDetails::class, 'FORWARD_TO_IVR' => ForwardToIvrActionDetails::class, 'FORWARD_TO_MARKUP_LANGUAGE' => ForwardToMarkupLanguageDetails::class, 'FORWARD_TO_PSTN' => ForwardToPstnActionDetails::class, 'FORWARD_TO_SUBSCRIPTION' => ForwardToSubscriptionDetails::class, 'VOICE_FORWARD_TO_ANSWERS' => VoiceForwardToAnswersDetails::class, 'VOICE_FORWARD_TO_CONVERSATIONS' => VoiceForwardToConversationsDetails::class, 'VOICE_NUMBER_MASKING' => VoiceNumberMaskingActionDetails::class, '7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.ForwardToAiAgentActionDetails' => ForwardToAiAgentActionDetails::class, '7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.ForwardToOperatorConnectDetails' => ForwardToOperatorConnectDetails::class, '7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.ForwardToWebRTCActionDetails' => ForwardToWebRTCActionDetails::class, '7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.VoiceCallDropActionDetails' => VoiceCallDropActionDetails::class, '7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.VoiceCallForwardToApplicationDetails' => VoiceCallForwardToApplicationDetails::class, '7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.VoiceForwardToConversationsWithFlowDetails' => VoiceForwardToConversationsWithFlowDetails::class, '7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.VoiceForwardToFlowDetails' => VoiceForwardToFlowDetails::class, '7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.VoiceForwardToFlowWithConversationsDetails' => VoiceForwardToFlowWithConversationsDetails::class]), Required]
    public ForwardToAiAgentActionDetails|ForwardToCallRoutingDetails|ForwardToIvrActionDetails|ForwardToMarkupLanguageDetails|ForwardToOperatorConnectDetails|ForwardToPstnActionDetails|ForwardToSubscriptionDetails|ForwardToWebRTCActionDetails|VoiceCallDropActionDetails|VoiceCallForwardToApplicationDetails|VoiceForwardToAnswersDetails|VoiceForwardToConversationsDetails|VoiceForwardToConversationsWithFlowDetails|VoiceForwardToFlowDetails|VoiceForwardToFlowWithConversationsDetails|VoiceNumberMaskingActionDetails $action;

    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public VoiceChannel $channel;

    #[Length(min: 0, max: 255)]
    public string $entityId;
}
