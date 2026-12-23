<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\MessageEventPayloadTags;
use \InfobipSDK\Enums\{CallDirection, ConversationPriority, ConversationStatus};
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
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
    public CallDirection $direction;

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
    public ConversationPriority $priority;

    #[Required]
    public ConversationQueue $queue;

    public string $shortId;

    #[Required]
    public ConversationStatus $status;

    public string $summary;

    #[Required]
    public MessageEventPayloadTags $tags;

    public string $timestamp;

    public string $topic;
}
