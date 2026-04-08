<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Like extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
    ];

    /**
     * @return BelongsTo<User>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Product>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public static function toggle(int $user_id, int $product_id): void
    {
        $like = self::query()
            ->where('user_id', $user_id)
            ->where('product_id', $product_id)
            ->first();

        if ($like) {
            $like->delete();
            return;
        }

        self::create([
            'user_id' => $user_id,
            'product_id' => $product_id,
        ]);
    }
}
