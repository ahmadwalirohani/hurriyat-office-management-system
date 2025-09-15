<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemDedication extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class,'created_user_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(ItemInventory::class,'item_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
