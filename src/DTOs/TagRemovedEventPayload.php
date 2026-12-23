<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TagRemovedEventPayloadTags;
use \InfobipSDK\Enums\{TagRemovedEventPayloadDirection, TagRemovedEventPayloadPriority, TagRemovedEventPayloadStatus};
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
final class TagRemovedEventPayload extends DTO
{
    #[Required]
    public ConversationAssignee $assignee;

    #[Required]
    public string $channel;

    #[Required]
    public Customer $customer;

    #[Required]
    public TagRemovedEventPayloadDirection $direction;

    #[Required]
    public ConversationForm $form;

    #[Required]
    public string $id;

    public InteractionContext $interaction;

    #[Required]
    public Invoker $invoker;

    public LastMessageData $lastMessage;

    #[Required]
    public TagRemovedEventPayloadPriority $priority;

    #[Required]
    public ConversationQueue $queue;

    #[Required]
    public Tag $removedTag;

    public string $shortId;

    #[Required]
    public TagRemovedEventPayloadStatus $status;

    public string $summary;

    #[Required]
    public TagRemovedEventPayloadTags $tags;

    public string $timestamp;

    public string $topic;
}
