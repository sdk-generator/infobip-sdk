<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TagArray;
use \InfobipSDK\Enums\{ClosedConversationEventPayloadPriority, ClosedConversationEventPayloadStatus, WebrtcDirection};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FormFieldUpdatedEventPayload extends DTO
{
    #[Required]
    public ConversationAssignee $assignee;

    #[Required]
    public string $channel;

    #[Required]
    public Customer $customer;

    #[Required]
    public WebrtcDirection $direction;

    #[Required]
    public FormField $field;

    #[Required]
    public ConversationForm $form;

    #[Required]
    public string $id;

    public InteractionContext $interaction;

    #[Required]
    public Invoker $invoker;

    public LastMessageData $lastMessage;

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
