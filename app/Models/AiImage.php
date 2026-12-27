<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AiImage\Size;
use App\Enums\AiImage\Status;
use Database\Factories\AiImageFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * An image a member asked the AI to design. `svg` is what the AI drew and never leaves the server; people get the PNG.
 * `base_svg` is the drawing a revision starts from.
 */
class AiImage extends Model
{
    /** @use HasFactory<AiImageFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'workspace_id', 'user_id', 'prompt', 'size', 'status', 'base_svg', 'svg', 'disk', 'path',
    ];

    protected $hidden = ['base_svg', 'svg'];

    protected $attributes = [
        'status' => Status::DEFAULT->value,
    ];

    protected static function booted(): void
    {
        static::deleted(fn (self $image) => $image->deleteFile());
    }

    protected function casts(): array
    {
        return [
            'size' => Size::class,
            'status' => Status::class,
        ];
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function url(): ?string
    {
        if (blank($this->path)) {
            return null;
        }

        return Storage::disk($this->disk)->url($this->path);
    }

    public function isDeletableBy(User $user): bool
    {
        return $this->user_id === $user->id || $user->isWorkspaceAdmin($this->workspace);
    }

    /**
     * Deletes the images one by one so each file goes with its row: a database cascade never reaches the model event.
     *
     * @param  Builder<AiImage>  $images
     */
    public static function deleteWithFiles(Builder $images): void
    {
        $images->chunkById(200, function ($chunk): void {
            $chunk->each(fn (self $image): bool => (bool) $image->delete());
        });
    }

    /**
     * A file that is already gone never fails the delete.
     */
    private function deleteFile(): void
    {
        if (blank($this->path)) {
            return;
        }

        try {
            Storage::disk($this->disk)->delete($this->path);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
