<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TagArray;
use \InfobipSDK\DTOs\MessageEventPayload\Message;
use \InfobipSDK\Enums\{
    CallRecordingDirection, ClosedConversationEventPayloadPriority, ClosedConversationEventPayloadStatus
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessageEventPayload extends DTO
{
    #[Required]
    public ConversationAssignee $assignee;

    public AuthenticationData $authentication;

    #[Required]
    public string $channel;

    #[Required]
    public Customer $customer;

    #[Required]
    public CallRecordingDirection $direction;

    #[Required]
    public ConversationForm $form;

    #[Required]
    public string $id;

    public InteractionContext $interaction;

    #[Required]
    public Invoker $invoker;

    #[Required]
    public Message $message;

    #[Required]
    public ClosedConversationEventPayloadPriority $priority;

    #[Required]
    public ConversationQueue $queue;

    public string $shortId;

    #[Required]
    public ClosedConversationEventPayloadStatus $status;

    public string $summary;

    #[Required]
    public TagArray $tags;

    public string $timestamp;

    public string $topic;
}
