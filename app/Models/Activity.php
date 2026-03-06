<?php

namespace App\Models;

use App\Models\Filters\WhereInFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Lacodix\LaravelModelFilter\Traits\HasFilters;

/**
 * @property int $id
 * @property int $project_id
 * @property int $user_id
 * @property string $title
 * @property string $subtitle
 * @property int $activity_capable_id
 * @property string $activity_capable_type
 * @property \Illuminate\Support\Carbon $created_at
 * @property-read Model|\Eloquent $activityCapable
 * @property-read \App\Models\Project|null $project
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activity filter(array $values, string $group = '__default')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activity filterByQueryString(string $group = '__default')
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activity newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activity newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activity query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activity whereActivityCapableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activity whereActivityCapableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activity whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activity whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activity whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activity whereSubtitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activity whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Activity whereUserId($value)
 * @mixin \Eloquent
 */
class Activity extends Model
{
  use HasFilters;

  const UPDATED_AT = null;

  protected $fillable = [
    'user_id',
    'project_id',
    'title',
    'subtitle',
    'created_at',
  ];

  public function filters(): array
  {
    return [
      (new WhereInFilter('project_id'))->setQueryName('project'),
    ];
  }

  public function project(): BelongsTo
  {
    return $this->belongsTo(Project::class);
  }

  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  public function activityCapable(): MorphTo
  {
    return $this->morphTo();
  }
}
