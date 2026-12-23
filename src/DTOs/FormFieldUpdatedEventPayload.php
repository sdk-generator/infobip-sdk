<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FormFieldUpdatedEventPayloadTags;
use \InfobipSDK\Enums\{
    FormFieldUpdatedEventPayloadDirection, FormFieldUpdatedEventPayloadPriority, FormFieldUpdatedEventPayloadStatus
};
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
final class FormFieldUpdatedEventPayload extends DTO
{
    #[Required]
    public ConversationAssignee $assignee;

    #[Required]
    public string $channel;

    #[Required]
    public Customer $customer;

    #[Required]
    public FormFieldUpdatedEventPayloadDirection $direction;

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
    public FormFieldUpdatedEventPayloadPriority $priority;

    #[Required]
    public ConversationQueue $queue;

    public string $shortId;

    #[Required]
    public FormFieldUpdatedEventPayloadStatus $status;

    public string $summary;

    #[Required]
    public FormFieldUpdatedEventPayloadTags $tags;

    public string $timestamp;

    public string $topic;
}
