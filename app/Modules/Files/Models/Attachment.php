<?php

namespace App\Modules\Files\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property string $id
 * @property string|null $user_id
 * @property string $name
 * @property string $path
 * @property string $disk
 * @property string|null $mime_type
 * @property int $size
 */
class Attachment extends Model
{
    use HasUlids;

    protected $fillable = [
        'user_id',
        'name',
        'path',
        'disk',
        'mime_type',
        'size',
        'attachable_type',
        'attachable_id',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function attachable(): MorphTo
    {
        return $this->morphTo();
    }
}
