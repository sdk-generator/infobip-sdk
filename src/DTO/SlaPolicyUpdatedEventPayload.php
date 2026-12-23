<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\SlaPolicyUpdatedEventPayloadTags;
use \InfobipSDK\Enums\{CallDirection, ConversationPriority, ConversationStatus};
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
final class SlaPolicyUpdatedEventPayload extends DTO
{
    #[Required]
    public ConversationAssignee $assignee;

    #[Required]
    public string $channel;

    #[Required]
    public Customer $customer;

    #[Required]
    public CallDirection $direction;

    #[Required]
    public ConversationForm $form;

    #[Required]
    public string $id;

    public InteractionContext $interaction;

    #[Required]
    public Invoker $invoker;

    public LastMessageData $lastMessage;

    #[Required]
    public Policy $policy;

    #[Required]
    public ConversationPriority $priority;

    #[Required]
    public ConversationQueue $queue;

    public string $shortId;

    #[Required]
    public ConversationStatus $status;

    public string $summary;

    #[Required]
    public SlaPolicyUpdatedEventPayloadTags $tags;

    public string $timestamp;

    public string $topic;
}
