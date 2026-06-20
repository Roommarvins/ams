<?php

namespace App\Http\Requests;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        /** @var Conversation $conversation */
        $conversation = $this->route('conversation');

        return [
            'body' => ['nullable', 'string', 'max:2000'],
            'reply_to_id' => [
                'nullable',
                'integer',
                Rule::exists('messages', 'id')->where('conversation_id', $conversation->id),
            ],
            'type' => ['nullable', Rule::in([
                Message::TYPE_TEXT,
                Message::TYPE_IMAGE,
                Message::TYPE_FILE,
                Message::TYPE_VOICE,
                Message::TYPE_POLL,
            ])],
            'attachment' => ['nullable', 'file'],
            'poll_question' => ['nullable', 'string', 'max:500'],
            'poll_options' => ['nullable', 'array', 'min:2', 'max:6'],
            'poll_options.*' => ['string', 'max:200'],
            'voice_duration' => ['nullable', 'numeric', 'min:0'],
            'waveform' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            /** @var Conversation $conversation */
            $conversation = $this->route('conversation');
            $type = $this->input('type', Message::TYPE_TEXT);
            $hasBody = filled($this->input('body'));
            $hasAttachment = $this->hasFile('attachment');

            if ($type === Message::TYPE_POLL) {
                if (! $conversation->isMentorshipGroup()) {
                    $validator->errors()->add('type', 'Polls are only available in group chats.');

                    return;
                }

                if (! filled($this->input('poll_question')) || ! is_array($this->input('poll_options')) || count($this->input('poll_options')) < 2) {
                    $validator->errors()->add('poll_question', 'A poll requires a question and at least two options.');
                }

                return;
            }

            if (in_array($type, [Message::TYPE_IMAGE, Message::TYPE_FILE, Message::TYPE_VOICE], true)) {
                if (! $hasAttachment) {
                    $validator->errors()->add('attachment', 'An attachment is required for this message type.');
                }

                if ($type === Message::TYPE_VOICE && $this->filled('waveform')) {
                    $waveform = json_decode($this->input('waveform'), true);
                    if (! is_array($waveform)) {
                        $validator->errors()->add('waveform', 'Waveform must be a JSON array of peak values.');
                    } elseif (count($waveform) > 48) {
                        $validator->errors()->add('waveform', 'Waveform may contain at most 48 values.');
                    } else {
                        foreach ($waveform as $index => $value) {
                            if (! is_numeric($value) || (float) $value < 0 || (float) $value > 1) {
                                $validator->errors()->add('waveform', 'Each waveform value must be a number between 0 and 1.');
                                break;
                            }
                        }
                    }
                }

                return;
            }

            if (! $hasBody) {
                $validator->errors()->add('body', 'Message body is required.');
            }
        });
    }
}
