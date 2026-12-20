<?php

namespace App\Mail\Transports;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\MessageConverter;

class BrevoTransport extends AbstractTransport
{
    public function __construct(
        protected string $apiKey,
        protected string $endpoint = 'https://api.brevo.com/v3/smtp/email',
        protected int $timeout = 15,
    ) {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        if (blank($this->apiKey)) {
            throw new TransportException('Brevo API key is not configured. Set BREVO_API_KEY in your environment.');
        }

        $email = MessageConverter::toEmail($message->getOriginalMessage());
        $envelope = $message->getEnvelope();

        $payload = [
            'sender' => $this->formatAddress($envelope->getSender()),
            'to' => $this->formatAddresses($this->getRecipients($email, $envelope)),
            'subject' => (string) $email->getSubject(),
        ];

        $cc = $this->formatAddresses($email->getCc());
        if ($cc !== []) {
            $payload['cc'] = $cc;
        }

        $bcc = $this->formatAddresses($email->getBcc());
        if ($bcc !== []) {
            $payload['bcc'] = $bcc;
        }

        $replyTo = $email->getReplyTo();
        if ($replyTo !== []) {
            $payload['replyTo'] = $this->formatAddress($replyTo[0]);
        }

        $htmlBody = $email->getHtmlBody();
        if (is_string($htmlBody) && $htmlBody !== '') {
            $payload['htmlContent'] = $htmlBody;
        }

        $textBody = $email->getTextBody();
        if (is_string($textBody) && $textBody !== '') {
            $payload['textContent'] = $textBody;
        }

        $attachments = $this->formatAttachments($email);
        if ($attachments !== []) {
            $payload['attachment'] = $attachments;
        }

        try {
            $response = Http::withHeaders([
                'api-key' => $this->apiKey,
                'accept' => 'application/json',
            ])
                ->timeout($this->timeout)
                ->post($this->endpoint, $payload);
        } catch (ConnectionException $exception) {
            throw new TransportException(
                sprintf('Request to Brevo API failed. Reason: %s', $exception->getMessage()),
                0,
                $exception
            );
        }

        if (! $response->successful()) {
            $reason = $response->json('message') ?? $response->body();

            throw new TransportException(
                sprintf('Request to Brevo API failed with status %d. Reason: %s', $response->status(), $reason),
                $response->status()
            );
        }

        $messageId = $response->json('messageId');
        if (is_string($messageId) && $messageId !== '') {
            $email->getHeaders()->addHeader('X-Brevo-Message-ID', $messageId);
        }
    }

    /**
     * @return array<int, Address>
     */
    protected function getRecipients(Email $email, Envelope $envelope): array
    {
        $excluded = array_merge($email->getCc(), $email->getBcc());

        return array_values(array_filter(
            $envelope->getRecipients(),
            static fn (Address $address): bool => ! in_array($address, $excluded, true),
        ));
    }

    /**
     * @return array{email: string, name?: string}
     */
    protected function formatAddress(Address $address): array
    {
        $formatted = ['email' => $address->getAddress()];

        if ($address->getName() !== '') {
            $formatted['name'] = $address->getName();
        }

        return $formatted;
    }

    /**
     * @param  array<int, Address>  $addresses
     * @return array<int, array{email: string, name?: string}>
     */
    protected function formatAddresses(array $addresses): array
    {
        return array_values(array_map(
            fn (Address $address): array => $this->formatAddress($address),
            $addresses,
        ));
    }

    /**
     * @return array<int, array{name: string, content: string}>
     */
    protected function formatAttachments(Email $email): array
    {
        $attachments = [];

        foreach ($email->getAttachments() as $attachment) {
            $filename = $attachment->getFilename() ?: 'attachment';

            $attachments[] = [
                'name' => $filename,
                'content' => base64_encode($attachment->getBody()),
            ];
        }

        return $attachments;
    }

    public function __toString(): string
    {
        return 'brevo';
    }
}
