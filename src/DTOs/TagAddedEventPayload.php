<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TagAddedEventPayloadTags;
use \InfobipSDK\Enums\{Direction3, Priority, Status7};
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
final class TagAddedEventPayload extends DTO
{
    #[Required]
    public Tag $addedTag;

    #[Required]
    public ConversationAssignee $assignee;

    #[Required]
    public string $channel;

    #[Required]
    public Customer $customer;

    #[Required]
    public Direction3 $direction;

    #[Required]
    public ConversationForm $form;

    #[Required]
    public string $id;

    public InteractionContext $interaction;

    #[Required]
    public Invoker $invoker;

    public LastMessageData $lastMessage;

    #[Required]
    public Priority $priority;

    #[Required]
    public ConversationQueue $queue;

    public string $shortId;

    #[Required]
    public Status7 $status;

    public string $summary;

    #[Required]
    public TagAddedEventPayloadTags $tags;

    public string $timestamp;

    public string $topic;
}
