<?php

namespace App\Services;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MailDeliveryService
{
    public function send(
        Mailable $mailable,
        string $toEmail,
        ?string $toName = null,
        ?string $category = null
    ): ?string
    {
        if ($this->isMailtrapApiEnabled()) {
            return $this->sendViaMailtrapApi($mailable, $toEmail, $toName, $category);
        }

        Mail::to($toEmail)->send($mailable);

        return null;
    }

    protected function isMailtrapApiEnabled(): bool
    {
        return (string) config('services.mailtrap.api_token', '') !== '';
    }

    protected function sendViaMailtrapApi(
        Mailable $mailable,
        string $toEmail,
        ?string $toName = null,
        ?string $category = null
    ): ?string {
        $token = (string) config('services.mailtrap.api_token', '');
        $endpoint = (string) config('services.mailtrap.api_endpoint', 'https://send.api.mailtrap.io/api/send');
        $timeout = (int) config('services.mailtrap.api_timeout', 15);
        $delayMs = (int) config('services.mailtrap.send_delay_ms', 0);

        if ($token === '') {
            throw new \RuntimeException('MAILTRAP_API_TOKEN no configurado.');
        }

        $html = $mailable->render();
        $subject = $mailable->subject ?: Str::title(Str::snake(class_basename($mailable), ' '));
        $text = $this->toPlainText($html);

        $fromConfig = config('mail.from', []);
        $fromEmail = $fromConfig['address'] ?? null;
        $fromName = $fromConfig['name'] ?? config('app.name');
        $fromAvatar = $fromConfig['avatar'] ?? null;

        if (! $fromEmail) {
            throw new \RuntimeException('MAIL_FROM_ADDRESS no configurado.');
        }

        $fromPayload = [
            'email' => $fromEmail,
            'name' => $fromName,
        ];

        // Agregar avatar si está disponible (para Mailtrap)
        if ($fromAvatar) {
            // Asegurar que sea una URL absoluta
            if (!str_starts_with($fromAvatar, 'http')) {
                $fromAvatar = url($fromAvatar);
            }
            $fromPayload['avatar_url'] = $fromAvatar;
        }

        $payload = [
            'from' => $fromPayload,
            'to' => [
                array_filter([
                    'email' => $toEmail,
                    'name' => $toName,
                ], static fn ($value) => $value !== null && $value !== ''),
            ],
            'subject' => $subject,
            'html' => $html,
            'text' => $text,
        ];

        $attachments = $this->extractMailtrapAttachments($mailable);
        if ($attachments !== []) {
            $payload['attachments'] = $attachments;
        }

        if ($category) {
            $payload['category'] = $category;
        }

        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout($timeout)
            ->post($endpoint, $payload);

        if (! $response->successful()) {
            $errorBody = Str::limit(trim($response->body()), 500, '...');

            Log::error('Mailtrap API error', [
                'status' => $response->status(),
                'body' => $errorBody,
            ]);

            throw new \RuntimeException(
                'Mailtrap API error: ' . $response->status() . ($errorBody !== '' ? ' - ' . $errorBody : '')
            );
        }

        if ($delayMs > 0) {
            usleep($delayMs * 1000);
        }

        $data = $response->json();

        if (is_array($data)) {
            if (! empty($data['message_id'])) {
                return (string) $data['message_id'];
            }

            if (! empty($data['message_ids']) && is_array($data['message_ids'])) {
                return (string) $data['message_ids'][0];
            }
        }

        return null;
    }

    protected function extractMailtrapAttachments(Mailable $mailable): array
    {
        $attachments = [];

        foreach ($mailable->attachments as $attachment) {
            $path = $attachment['file'] ?? null;

            if (! $path || ! File::exists($path)) {
                continue;
            }

            $options = $attachment['options'] ?? [];
            $filename = $options['as'] ?? basename($path);
            $mime = $options['mime'] ?? File::mimeType($path) ?? 'application/octet-stream';

            $attachments[] = [
                'content' => base64_encode(File::get($path)),
                'filename' => $filename,
                'disposition' => $options['disposition'] ?? 'attachment',
                'type' => $mime,
            ];
        }

        foreach ($mailable->rawAttachments as $attachment) {
            $options = $attachment['options'] ?? [];

            $attachments[] = [
                'content' => base64_encode((string) ($attachment['data'] ?? '')),
                'filename' => $attachment['name'] ?? 'attachment.bin',
                'disposition' => $options['disposition'] ?? 'attachment',
                'type' => $options['mime'] ?? 'application/octet-stream',
            ];
        }

        foreach ($mailable->diskAttachments as $attachment) {
            $disk = $attachment['disk'] ?? config('filesystems.default');
            $path = $attachment['path'] ?? null;

            if (! $path || ! Storage::disk($disk)->exists($path)) {
                continue;
            }

            $options = $attachment['options'] ?? [];
            $filename = $attachment['name'] ?? basename($path);
            $mime = $options['mime'] ?? Storage::disk($disk)->mimeType($path) ?? 'application/octet-stream';

            $attachments[] = [
                'content' => base64_encode((string) Storage::disk($disk)->get($path)),
                'filename' => $filename,
                'disposition' => $options['disposition'] ?? 'attachment',
                'type' => $mime,
            ];
        }

        return collect($attachments)
            ->filter(fn (array $attachment) => $attachment['content'] !== '')
            ->unique(fn (array $attachment) => $attachment['filename'] . '|' . $attachment['type'])
            ->values()
            ->all();
    }

    protected function toPlainText(string $html): string
    {
        $text = trim(preg_replace('/\s+/', ' ', strip_tags($html)));

        return $text !== '' ? $text : ' ';
    }
}
