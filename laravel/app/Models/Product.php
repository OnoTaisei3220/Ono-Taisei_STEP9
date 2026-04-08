<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'user_id',
        'company_id',
        'product_name',
        'price',
        'stock',
        'description',
        'img_path',
    ];

    /**
     * ログインユーザ以外の商品に絞る（商品番号昇順）。null の場合は全件。
     */
    public function scopeExcludeUser(Builder $query, ?int $user_id): void
    {
        if ($user_id !== null) {
            $query->where('user_id', '!=', $user_id);
        }
        $query->orderBy('id');
    }

    /**
     * 商品名部分一致・価格範囲で検索
     */
    public function scopeSearch(Builder $query, ?string $product_name, ?int $min_price, ?int $max_price): void
    {
        if ($product_name !== null && $product_name !== '') {
            $query->where('product_name', 'like', '%' . $product_name . '%');
        }
        if ($min_price !== null && $min_price !== '') {
            $query->where('price', '>=', (int) $min_price);
        }
        if ($max_price !== null && $max_price !== '') {
            $query->where('price', '<=', (int) $max_price);
        }
    }

    /**
     * 商品一覧用データを取得（ログインユーザ除外・検索条件・商品番号昇順）。
     *
     * @return Collection<int, self>
     */
    public static function getIndexProducts(
        ?int $user_id,
        ?string $product_name,
        ?int $min_price,
        ?int $max_price
    ): Collection {
        $query = self::query()
            ->with(['company'])
            ->excludeUser($user_id);

        if ($product_name !== null || $min_price !== null || $max_price !== null) {
            $query->search($product_name, $min_price, $max_price);
        }

        return $query->get();
    }

    public static function findWithCompanyOrFail(int $id): self
    {
        return self::query()->with('company')->findOrFail($id);
    }

    public static function findOwnedOrFail(int $user_id, int $id): self
    {
        return self::query()->where('user_id', $user_id)->findOrFail($id);
    }

    public static function findOwnedWithCompanyOrFail(int $user_id, int $id): self
    {
        return self::query()->with('company')->where('user_id', $user_id)->findOrFail($id);
    }

    public function isLikedBy(int $user_id): bool
    {
        return $this->likes()->where('user_id', $user_id)->exists();
    }

    public function isPurchasable(int $quantity): bool
    {
        return $this->stock >= $quantity;
    }

    public function purchaseBy(int $user_id, int $quantity): void
    {
        $this->sales()->create([
            'user_id' => $user_id,
            'quantity' => $quantity,
        ]);
        $this->decrement('stock', $quantity);
    }

    /**
     * @return BelongsTo<User>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Company>
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * @return HasMany<Sale>
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * @return HasMany<Like>
     */
    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }
}
