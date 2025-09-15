<?php

namespace App\Models;

use App\Casts\ImageToURLCast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemInventory extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class,'created_user_id');
    }

     /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'image' => ImageToURLCast::class
        ];
    }

}
