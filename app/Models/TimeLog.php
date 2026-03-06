<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $task_id
 * @property int $user_id
 * @property int|null $minutes
 * @property int|null $timer_start
 * @property int|null $timer_stop
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property-read \App\Models\Task|null $task
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TimeLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TimeLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TimeLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TimeLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TimeLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TimeLog whereMinutes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TimeLog whereTaskId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TimeLog whereTimerStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TimeLog whereTimerStop($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TimeLog whereUserId($value)
 * @mixin \Eloquent
 */
class TimeLog extends Model
{
  protected $fillable = [
    'task_id',
    'user_id',
    'minutes',
    'timer_start',
    'timer_stop',
  ];

  const UPDATED_AT = null;

  protected $casts = [
    'minutes' => 'integer',
  ];

  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  public function task(): BelongsTo
  {
    return $this->belongsTo(Task::class);
  }
}
