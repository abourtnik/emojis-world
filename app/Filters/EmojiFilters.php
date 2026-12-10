<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class EmojiFilters extends Filter
{
    /**
     * @param  string[]  $categories
     */
    public function categories(array $categories): Builder
    {
        return $this->builder->whereIn('category_id', $categories);
    }

    /**
     * @param  string[]  $subCategories
     */
    public function subCategories(array $subCategories): Builder
    {
        return $this->builder->whereIn('sub_category_id', $subCategories);
    }

    /**
     * @param  string[]  $versions
     */
    public function versions(array $versions): Builder
    {
        return $this->builder->whereIn('version', $versions);
    }

    public function limit(int $limit): Builder
    {
        return $this->builder->limit($limit);
    }
}
