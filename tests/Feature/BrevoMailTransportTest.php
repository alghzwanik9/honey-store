<?php

namespace Tests\Feature;

use App\Mail\Transports\BrevoTransport;
use Illuminate\Http\Client\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class BrevoMailTransportTest extends TestCase
{
    public function test_brevo_mailer_sends_email_via_https_api(): void
    {
        config([
            'mail.default' => 'brevo',
            'mail.from.address' => 'sender@riwaa.store',
            'mail.from.name' => 'Riwaa Honey',
            'services.brevo.key' => 'xkeysib-test-key',
            'services.brevo.endpoint' => 'https://api.brevo.com/v3/smtp/email',
        ]);

        Http::fake([
            'https://api.brevo.com/v3/smtp/email' => Http::response(['messageId' => '<msg-123@brevo>'], 201),
        ]);

        Mail::mailer('brevo')->send([], [], function (Message $message): void {
            $message->to('admin@example.com', 'Admin')
                ->cc('cc@example.com')
                ->bcc('bcc@example.com')
                ->replyTo('support@riwaa.store', 'Support')
                ->subject('Reset Password')
                ->html('<p>Reset link</p>')
                ->text('Reset link')
                ->attachData('%PDF-1.4-fake', 'invoice-1.pdf', ['mime' => 'application/pdf']);
        });

        Http::assertSent(function (Request $request): bool {
            $body = $request->data();

            return $request->url() === 'https://api.brevo.com/v3/smtp/email'
                && $request->hasHeader('api-key', 'xkeysib-test-key')
                && $body['sender'] === ['email' => 'sender@riwaa.store', 'name' => 'Riwaa Honey']
                && $body['to'] === [['email' => 'admin@example.com', 'name' => 'Admin']]
                && $body['cc'] === [['email' => 'cc@example.com']]
                && $body['bcc'] === [['email' => 'bcc@example.com']]
                && $body['replyTo'] === ['email' => 'support@riwaa.store', 'name' => 'Support']
                && $body['subject'] === 'Reset Password'
                && $body['htmlContent'] === '<p>Reset link</p>'
                && $body['textContent'] === 'Reset link'
                && $body['attachment'] === [[
                    'name' => 'invoice-1.pdf',
                    'content' => base64_encode('%PDF-1.4-fake'),
                ]];
        });
    }

    public function test_brevo_transport_fails_when_api_key_is_missing(): void
    {
        config([
            'services.brevo.key' => '',
        ]);

        $this->expectException(TransportException::class);
        $this->expectExceptionMessage('BREVO_API_KEY');

        Mail::mailer('brevo')->raw('Hello', function (Message $message): void {
            $message->to('admin@example.com')->subject('Test');
        });
    }

    public function test_brevo_transport_surfaces_api_errors(): void
    {
        config([
            'services.brevo.key' => 'xkeysib-invalid',
            'services.brevo.endpoint' => 'https://api.brevo.com/v3/smtp/email',
        ]);

        Http::fake([
            'https://api.brevo.com/v3/smtp/email' => Http::response(['message' => 'Key not found'], 401),
        ]);

        $this->expectException(TransportException::class);
        $this->expectExceptionMessage('Key not found');

        Mail::mailer('brevo')->raw('Hello', function (Message $message): void {
            $message->to('admin@example.com')->subject('Test');
        });
    }

    public function test_brevo_transport_string_identifier(): void
    {
        $transport = new BrevoTransport('test-key');

        $this->assertSame('brevo', (string) $transport);
    }
}
