<?php

namespace App\Http\Requests\Admin\Concerns;

use App\Models\Activity;
use App\Models\Announcement;
use App\Services\ContentMediaUploadLimits;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Validator;

trait ValidatesContentMedia
{
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $files = $this->file('media_files', []);
            $limits = app(ContentMediaUploadLimits::class);

            foreach (is_array($files) ? $files : [] as $index => $file) {
                if (! $file instanceof UploadedFile || ! $file->isValid()) {
                    continue;
                }

                $mime = $file->getMimeType() ?? '';

                if (str_starts_with($mime, 'image/')) {
                    if (! in_array($mime, [
                        'image/jpeg',
                        'image/png',
                        'image/gif',
                        'image/webp',
                        'image/avif',
                        'image/bmp',
                    ], true)) {
                        $validator->errors()->add(
                            "media_files.{$index}",
                            'Each image must use a supported raster image format.',
                        );

                        continue;
                    }

                    $imageValidation = validator(
                        ['file' => $file],
                        ['file' => ['image', 'max:5120']],
                        ['file.max' => 'Each image must be 5 MB or smaller.'],
                    );

                    if ($imageValidation->fails()) {
                        foreach ($imageValidation->errors()->all() as $message) {
                            $validator->errors()->add("media_files.{$index}", $message);
                        }
                    }

                    continue;
                }

                if (! in_array($mime, ['video/mp4', 'video/webm', 'video/quicktime'], true)) {
                    $validator->errors()->add(
                        "media_files.{$index}",
                        'Each attachment must be a supported image or video file.',
                    );

                    continue;
                }

                if ($file->getSize() > $limits->videoMaxBytes()) {
                    $validator->errors()->add(
                        "media_files.{$index}",
                        'Each video must remain within this server configured upload limit.',
                    );
                }
            }

            $owner = $this->route('announcement') ?? $this->route('activity');
            $removedIds = array_map('intval', (array) $this->input('remove_media_ids', []));

            foreach ((array) $this->input('remove_media_ids', []) as $id) {
                if (! $owner instanceof Announcement && ! $owner instanceof Activity
                    || ! ctype_digit((string) $id)
                    || ! $owner->media()->whereKey((int) $id)->exists()) {
                    $validator->errors()->add('remove_media_ids', 'A selected attachment does not belong to this post.');
                    break;
                }
            }

            foreach ((array) $this->input('media_order', []) as $token => $position) {
                if (! is_numeric($position) || (int) $position < 0) {
                    $validator->errors()->add('media_order', 'Attachment positions must be non-negative numbers.');

                    break;
                }

                if (preg_match('/^existing:(\d+)$/', (string) $token, $matches)) {
                    $id = (int) $matches[1];
                    if (! $owner instanceof Announcement && ! $owner instanceof Activity
                        || ! $owner->media()->whereKey($id)->exists()) {
                        $validator->errors()->add('media_order', 'An ordered attachment does not belong to this post.');

                        break;
                    }

                    if (in_array($id, $removedIds, true)) {
                        continue;
                    }

                    continue;
                }

                if (preg_match('/^upload:(\d+)$/', (string) $token, $matches)) {
                    if (! array_key_exists((int) $matches[1], is_array($files) ? $files : [])) {
                        $validator->errors()->add('media_order', 'An ordered upload is missing.');

                        break;
                    }

                    continue;
                }

                $validator->errors()->add('media_order', 'An attachment position is invalid.');

                break;
            }

            if (! $this->exists('thumbnail_selection')
                || $this->input('thumbnail_selection') === null
                || $this->input('thumbnail_selection') === '') {
                return;
            }

            $selection = (string) $this->input('thumbnail_selection');
            if (preg_match('/^existing:(\d+)$/', $selection, $matches)) {
                $id = (int) $matches[1];
                $valid = ($owner instanceof Announcement || $owner instanceof Activity)
                    && ! in_array($id, $removedIds, true)
                    && $owner->media()
                        ->whereKey($id)
                        ->where('kind', 'image')
                        ->exists();

                if (! $valid) {
                    $validator->errors()->add(
                        'thumbnail_selection',
                        'Choose an image attachment belonging to this post.',
                    );
                }

                return;
            }

            if (preg_match('/^upload:(\d+)$/', $selection, $matches)) {
                $file = is_array($files) ? ($files[(int) $matches[1]] ?? null) : null;
                if (! $file instanceof UploadedFile || ! str_starts_with($file->getMimeType() ?? '', 'image/')) {
                    $validator->errors()->add(
                        'thumbnail_selection',
                        'The selected thumbnail must be an uploaded image attachment.',
                    );
                }

                return;
            }

            $validator->errors()->add('thumbnail_selection', 'The selected thumbnail is invalid.');
        });
    }
}
