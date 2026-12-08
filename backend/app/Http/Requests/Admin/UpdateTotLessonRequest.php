<?php

namespace App\Http\Requests\Admin;

use App\Support\TotMedia;
use App\Support\YouTubeUrl;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTotLessonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tot_grade_id' => ['required', 'integer', 'exists:tot_grades,id'],
            'lesson_number' => ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'media_type' => ['required', Rule::in(['video_upload', 'youtube'])],
            'video_file' => ['exclude_unless:media_type,video_upload', 'nullable', 'file', 'mimetypes:'.implode(',', TotMedia::acceptedMimeTypes()), 'max:'.TotMedia::maximumUploadKilobytes()],
            'youtube_url' => ['exclude_unless:media_type,youtube', 'required_if:media_type,youtube', 'nullable', 'url', 'max:2048', function (string $attribute, mixed $value, \Closure $fail): void {
                if ($value !== null && YouTubeUrl::normalize((string) $value) === null) {
                    $fail('The YouTube URL must use a supported YouTube host and a valid video ID.');
                }
            }],
            'duration_seconds' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function withValidator($validator): void
    {
        $lesson = $this->route('lesson');
        $validator->after(function ($validator) use ($lesson): void {
            $gradeId = $this->input('tot_grade_id');
            $number = $this->input('lesson_number');
            $collection = $this->query('collection', 'student');
            if (is_numeric($gradeId) && ! \App\Models\TotGrade::query()->whereKey((int) $gradeId)->where('collection', $collection)->exists()) {
                $validator->errors()->add('tot_grade_id', 'Choose a course from the selected video collection.');
            }
            if ($lesson instanceof \App\Models\TotLesson && is_numeric($gradeId) && is_numeric($number)
                && \App\Models\TotLesson::query()->whereKeyNot($lesson->getKey())->where('tot_grade_id', (int) $gradeId)->where('lesson_number', (int) $number)->exists()) {
                $validator->errors()->add('lesson_number', 'A lesson number is already used in this grade.');
            }
            if ($this->input('media_type') === 'video_upload' && ! $this->hasFile('video_file')
                && $lesson instanceof \App\Models\TotLesson && $lesson->video_path === null) {
                $validator->errors()->add('video_file', 'A video file is required when creating uploaded-video media.');
            }
        });
    }
}
