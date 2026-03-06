<?php

namespace App\Models;

use App\Enums\PricingType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Lacodix\LaravelModelFilter\Traits\IsSearchable;
use Lacodix\LaravelModelFilter\Traits\IsSortable;
use LaravelArchivable\Archivable;
use Overtrue\LaravelFavorite\Traits\Favoriteable;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

/**
 * @property int $id
 * @property int $client_company_id
 * @property string $name
 * @property string|null $description
 * @property PricingType $default_pricing_type
 * @property int|null $rate
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $archived_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \OwenIt\Auditing\Models\Audit> $audits
 * @property-read int|null $audits_count
 * @property-read \App\Models\ClientCompany $clientCompany
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $favoritedByAuthUser
 * @property-read int|null $favorited_by_auth_user_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $favoriters
 * @property-read int|null $favoriters_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Overtrue\LaravelFavorite\Favorite> $favorites
 * @property-read int|null $favorites_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TaskGroup> $taskGroups
 * @property-read int|null $task_groups_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Task> $tasks
 * @property-read int|null $tasks_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project search(?string $search, array|string|null $searchable = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project searchByQueryString()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project sort(?array $sort = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project sortByQueryString()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereArchivedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereClientCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereDefaultPricingType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Project extends Model implements AuditableContract
{
  use Archivable, Auditable, Favoriteable, IsSearchable, IsSortable;

  protected $fillable = [
    'name',
    'description',
    'default_pricing_type',
    'rate',
    'client_company_id',
  ];

  protected $searchable = [
    'name',
  ];

  protected $observables = [
    'archived',
    'unArchived',
  ];

  protected $casts = [
    'default_pricing_type' => PricingType::class,
  ];

  public function clientCompany(): BelongsTo
  {
    return $this->belongsTo(ClientCompany::class);
  }

  public function users(): BelongsToMany
  {
    return $this->belongsToMany(User::class, 'project_user_access');
  }

  public function taskGroups(): HasMany
  {
    return $this->hasMany(TaskGroup::class);
  }

  public function tasks(): HasMany
  {
    return $this->hasMany(Task::class);
  }

  public function favoritedByAuthUser(): BelongsToMany
  {
    return $this->belongsToMany(
      config('auth.providers.users.model'),
      config('favorite.favorites_table'),
      'favoriteable_id',
      config('favorite.user_foreign_key')
    )
      ->where('favoriteable_type', $this->getMorphClass())
      ->where('user_id', auth()->id());
  }

  public function activities(): MorphMany
  {
    return $this->morphMany(Activity::class, 'activity_capable');
  }

  public static function dropdownValues(): array
  {
    return self::orderBy('name')
      ->get(['id', 'name'])
      ->map(fn($i) => ['value' => (string) $i->id, 'label' => $i->name])
      ->toArray();
  }
}
