<?php

namespace Database\Seeders;

use App\Models\OrganizationChartGroup;
use App\Models\OrganizationChartMember;
use App\Models\TotProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class PublicDirectoryContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(PublicDirectoryAccessSeeder::class);

        if (TotProfile::query()->exists() || OrganizationChartGroup::query()->exists() || OrganizationChartMember::query()->exists()) {
            $this->command?->warn('Directory content already exists. Import skipped to preserve dashboard changes.');

            return;
        }

        $source = realpath(__DIR__.'/assets/public-directory');
        if ($source === false || ! is_dir($source)) {
            throw new RuntimeException('Bundled seed photos are missing. Deploy backend/database/seeders/assets/public-directory before importing.');
        }

        $content = json_decode(
            file_get_contents(__DIR__.'/public-directory-content.json'),
            true,
            512,
            JSON_THROW_ON_ERROR,
        );
        $createdPaths = [];

        try {
            DB::transaction(function () use ($content, $source, &$createdPaths): void {
                foreach ($content['profiles'] as $profile) {
                    $profile['photo_path'] = $this->copyPhoto($source, $profile['photo_source'], 'media/tot-profiles', $createdPaths);
                    unset($profile['photo_source']);
                    TotProfile::query()->create($profile);
                }

                foreach ($content['organization_groups'] as $group) {
                    $members = $group['members'];
                    unset($group['members']);
                    $record = OrganizationChartGroup::query()->create($group);
                    foreach ($members as $member) {
                        $member['photo_path'] = $this->copyPhoto($source, $member['photo_source'], 'media/organization-chart', $createdPaths);
                        unset($member['photo_source']);
                        $record->members()->create($member);
                    }
                }
            });
        } catch (Throwable $error) {
            Storage::disk('public')->delete($createdPaths);

            throw $error;
        }

        $this->command?->info('ToT profiles and organization chart imported.');
    }

    private function copyPhoto(string $source, ?string $photo, string $folder, array &$createdPaths): ?string
    {
        if (! $photo) {
            return null;
        }

        $path = realpath($source.'/'.ltrim($photo, '/'));
        if ($path === false || ! str_starts_with($path, $source.DIRECTORY_SEPARATOR) || ! is_file($path)) {
            throw new RuntimeException("Legacy photo not found: {$photo}");
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $target = $folder.'/legacy-'.hash_file('sha256', $path).'.'.$extension;
        $disk = Storage::disk('public');
        if ($disk->exists($target)) {
            return $target;
        }

        $stream = fopen($path, 'rb');
        if ($stream === false) {
            throw new RuntimeException("Cannot read legacy photo: {$photo}");
        }

        try {
            $createdPaths[] = $target;
            if (! $disk->put($target, $stream)) {
                throw new RuntimeException("Cannot store legacy photo: {$photo}");
            }
        } finally {
            fclose($stream);
        }

        return $target;
    }
}
