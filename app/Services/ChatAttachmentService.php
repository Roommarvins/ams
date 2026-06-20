<?php

namespace App\Services;

use App\Models\Conversation;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ChatAttachmentService
{
    /**
     * @return array{path: string, original_name: string, mime: string, size: int, type: string}
     */
    public function store(UploadedFile $file, Conversation $conversation, string $kind): array
    {
        $maxMb = (int) config('ams.chat.max_attachment_mb', 10);
        $maxBytes = $maxMb * 1024 * 1024;

        if ($file->getSize() > $maxBytes) {
            throw new InvalidArgumentException("File exceeds the {$maxMb}MB limit.");
        }

        $mime = $file->getMimeType() ?? 'application/octet-stream';
        $allowed = $this->allowedMimesForKind($kind);

        if (! in_array($mime, $allowed, true)) {
            throw new InvalidArgumentException('File type is not allowed.');
        }

        $extension = $file->getClientOriginalExtension() ?: $file->extension() ?: 'bin';
        $filename = Str::uuid()->toString().'.'.strtolower($extension);
        $directory = 'chat/'.$conversation->id;
        $path = $file->storeAs($directory, $filename, 'public');

        return [
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime' => $mime,
            'size' => (int) $file->getSize(),
            'type' => $kind,
        ];
    }

    public function publicUrl(string $path): string
    {
        return Storage::disk('public')->url($path);
    }

    /**
     * @return list<string>
     */
    private function allowedMimesForKind(string $kind): array
    {
        return match ($kind) {
            'image' => config('ams.chat.allowed_image_mimes', []),
            'file' => config('ams.chat.allowed_file_mimes', []),
            'voice' => config('ams.chat.allowed_voice_mimes', []),
            default => [],
        };
    }
}
