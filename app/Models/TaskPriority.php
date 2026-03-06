<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $label
 * @property string $color
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskPriority newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskPriority newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskPriority query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskPriority whereColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskPriority whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskPriority whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskPriority whereLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskPriority whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TaskPriority whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class TaskPriority extends Model
{
  protected $fillable = ['label', 'color', 'order'];
}
