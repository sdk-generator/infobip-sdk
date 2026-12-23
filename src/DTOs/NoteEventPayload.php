<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NoteEventPayloadTags;
use \InfobipSDK\Enums\{NoteEventPayloadDirection, NoteEventPayloadPriority, NoteEventPayloadStatus};
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"tags":{"uniqueItems":true}}}')]
final class NoteEventPayload extends DTO
{
    #[Required]
    public ConversationAssignee $assignee;

    #[Required]
    public string $channel;

    #[Required]
    public Customer $customer;

    #[Required]
    public NoteEventPayloadDirection $direction;

    #[Required]
    public ConversationForm $form;

    #[Required]
    public string $id;

    public InteractionContext $interaction;

    #[Required]
    public Invoker $invoker;

    public LastMessageData $lastMessage;

    #[Required]
    public Note $note;

    #[Required]
    public NoteEventPayloadPriority $priority;

    #[Required]
    public ConversationQueue $queue;

    public string $shortId;

    #[Required]
    public NoteEventPayloadStatus $status;

    public string $summary;

    #[Required]
    public NoteEventPayloadTags $tags;

    public string $timestamp;

    public string $topic;
}
