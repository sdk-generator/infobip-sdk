<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessageEventPayloadTags;
use \InfobipSDK\Enums\{Direction3, Priority, Status7};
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
    public Direction3 $direction;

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
    public Priority $priority;

    #[Required]
    public ConversationQueue $queue;

    public string $shortId;

    #[Required]
    public Status7 $status;

    public string $summary;

    #[Required]
    public MessageEventPayloadTags $tags;

    public string $timestamp;

    public string $topic;
}
