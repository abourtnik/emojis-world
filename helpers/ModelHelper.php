<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property int $count
 * @property string|null $slug
 * @property string|null $emoji
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Emoji> $emojis
 * @property-read int|null $emojis_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SubCategory> $subCategories
 * @property-read int|null $sub_categories_count
 * @method static \Database\Factories\CategoryFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereEmoji($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereSlug($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperCategory {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $emoji
 * @property string $unicode
 * @property string|null $slug
 * @property string|null $description
 * @property int|null $group_id
 * @property \App\Enums\SkinTone $skin_tone
 * @property \App\Enums\SkinTone|null $skin_tone_2
 * @property \App\Enums\Gender $gender
 * @property \App\Enums\Direction $direction
 * @property int $category_id
 * @property int $sub_category_id
 * @property int|null $parent_id
 * @property int $count
 * @property numeric|null $version
 * @property mixed|null $keywords
 * @property-read mixed $base_id
 * @property-read \App\Models\Category $category
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Emoji> $children
 * @property-read int|null $children_count
 * @property-read mixed $codepoint
 * @property-read mixed $description_html
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Emoji> $group
 * @property-read int|null $group_count
 * @property-read mixed $is_children
 * @property-read mixed $is_parent
 * @property-read mixed $keywords_as_string
 * @property-read Emoji|null $parent
 * @property-read mixed $route
 * @property-read \App\Models\SubCategory $subCategory
 * @method static \Database\Factories\EmojiFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji filter(array $filters = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereDirection($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereEmoji($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereKeywords($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereSkinTone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereSkinTone2($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereSubCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereUnicode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji whereVersion($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Emoji withoutChildren()
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperEmoji {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string|null $emoji
 * @property string $image
 * @property string $slug
 * @property string|null $start_date
 * @property string|null $end_date
 * @property int $is_permanent
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Emoji> $emojis
 * @property-read int|null $emojis_count
 * @property-read mixed $image_url
 * @property-read mixed $route
 * @method static \Database\Factories\EventFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereEmoji($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereIsPermanent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Event whereStartDate($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperEvent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $visitor_id
 * @property int $emoji_id
 * @property \Illuminate\Support\Carbon $date
 * @property-read \App\Models\Emoji $emoji
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History whereEmojiId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|History whereVisitorId($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperHistory {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $ip
 * @property bool $banned
 * @property int $ignored
 * @method static \Database\Factories\IpFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ip newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ip newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ip query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ip whereBanned($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ip whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ip whereIgnored($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Ip whereIp($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperIp {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $method
 * @property string $url
 * @property int $response_status
 * @property int $response_time in milliseconds
 * @property \Illuminate\Support\Carbon $date
 * @property string $ip
 * @property string $user_agent
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Log newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Log newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Log query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Log whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Log whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Log whereIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Log whereMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Log whereResponseStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Log whereResponseTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Log whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Log whereUserAgent($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperLog {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property int $category_id
 * @property int $count
 * @property-read \App\Models\Category $category
 * @method static \Database\Factories\SubCategoryFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubCategory whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubCategory whereCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SubCategory whereName($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperSubCategory {}
}

