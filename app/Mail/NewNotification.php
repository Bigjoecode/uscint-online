<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class NewNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $url, $attachment, $body, $subject, $recipient, $salutaion;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($body, $subject, $recipient, $url = null, $attachment = null, $salutaion= null)
    {
        $this->url =  $url;
        $this->attachment = $attachment;
        $this->body =  $body;
        $this->subject = $subject;
        $this->recipient = $recipient;
        $this->salutaion = $salutaion;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.NewNotification',[
            'url' => $this->url,
            'attachment' => $this->attachment,
            'body' => $this->formatBody($this->body),
            'recipient' => $this->recipient,
        ])
        ->subject($this->subject);
    }

    private function formatBody($body): string
    {
        $body = (string) $body;

        if ($body === '') {
            return '';
        }

        if ($this->containsHtml($body)) {
            return $body;
        }

        $normalizedBody = str_replace(["\r\n", "\r"], "\n", trim($body));
        $normalizedBody = $this->normalizeUsdFormatting($normalizedBody);
        $paragraphs = preg_split("/\n{2,}/", $normalizedBody) ?: [];
        $formattedParagraphs = [];

        foreach ($paragraphs as $paragraph) {
            $lines = array_values(array_filter(array_map('trim', explode("\n", $paragraph)), static function ($line) {
                return $line !== '';
            }));

            foreach ($lines as $line) {
                $formattedParagraphs[] = '<p style="margin: 0 0 14px; color: #374151; font-size: 15px; line-height: 1.7;">' . e($line) . '</p>';
            }
        }

        return implode('', $formattedParagraphs);
    }

    private function containsHtml(string $body): bool
    {
        return preg_match('/<\s*[a-z][^>]*>/i', $body) === 1;
    }

    private function normalizeUsdFormatting(string $body): string
    {
        $body = preg_replace_callback('/\bUSD\s*([0-9][0-9,]*(?:\.[0-9]+)?)\b/i', static function ($matches) {
            return '$' . $matches[1];
        }, $body);

        return preg_replace_callback('/\b([0-9][0-9,]*(?:\.[0-9]+)?)\s*USD\b/i', static function ($matches) {
            return '$' . $matches[1];
        }, $body);
    }
}
