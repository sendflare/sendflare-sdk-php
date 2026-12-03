<?php

namespace Sendflare\SDK\Model;

/**
 * Send Email request entity
 */
class SendEmailReq
{
    public string $from;
    public string $to;
    public string $subject;
    public string $body;
    /** The plain text version of the message. */
    public ?string $text = null;
    public array $cc;
    public array $bcc;
    /** @var SendAttachment[] */
    public array $attachments = [];

    public function __construct(string $from, string $to, string $subject, string $body, array $cc, array $bcc)
    {
        $this->from = $from;
        $this->to = $to;
        $this->subject = $subject;
        $this->body = $body;
        $this->cc = $cc;
        $this->bcc = $bcc;
    }

    public function toArray(): array
    {
        return array_merge([
            'from' => $this->from,
            'to' => $this->to,
            'subject' => $this->subject,
            'body' => $this->body,
            'cc' => $this->cc,
            'bcc' => $this->bcc,
        ], $this->text !== null ? ['text' => $this->text] : [], $this->attachments ? ['attachments' => array_map(
            fn (SendAttachment $attachment): array => $attachment->toArray(),
            $this->attachments
        )] : []);
    }
}

