<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Lacodix\LaravelModelFilter\Traits\IsSearchable;
use Lacodix\LaravelModelFilter\Traits\IsSortable;
use LaravelArchivable\Archivable;

/**
 * @property int $id
 * @property string $name
 * @property string $color
 * @property \Illuminate\Support\Carbon|null $archived_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Label newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Label newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Label query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Label search(?string $search, array|string|null $searchable = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Label searchByQueryString()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Label sort(?array $sort = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Label sortByQueryString()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Label whereArchivedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Label whereColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Label whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Label whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Label whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Label whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Label extends Model
{
  use Archivable, IsSearchable, IsSortable;

  protected $fillable = ['name', 'color'];

  protected $searchable = [
    'name',
  ];

  protected $sortable = [
    'name' => 'asc',
  ];
}
