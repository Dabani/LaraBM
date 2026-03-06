<?php

namespace App\Models;

use App\Enums\Invoice as InvoiceEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Lacodix\LaravelModelFilter\Traits\IsSearchable;
use Lacodix\LaravelModelFilter\Traits\IsSortable;
use LaravelArchivable\Archivable;

/**
 * @property int $id
 * @property int $client_company_id
 * @property int $created_by_user_id
 * @property string $number
 * @property string $status
 * @property string $type
 * @property string|null $note
 * @property int $amount
 * @property int|null $amount_with_tax
 * @property int|null $hourly_rate
 * @property string|null $due_date
 * @property string|null $filename
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $archived_at
 * @property-read \App\Models\ClientCompany|null $clientCompany
 * @property-read \App\Models\User $createdByUser
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Task> $tasks
 * @property-read int|null $tasks_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice search(?string $search, array|string|null $searchable = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice searchByQueryString()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice sort(?array $sort = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice sortByQueryString()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereAmountWithTax($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereArchivedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereClientCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereCreatedByUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereDueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereFilename($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereHourlyRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Invoice whereType($value)
 * @mixin \Eloquent
 */
class Invoice extends Model
{
  use Archivable, IsSearchable, IsSortable;

  const UPDATED_AT = null;

  protected $fillable = [
    'client_company_id',
    'created_by_user_id',
    'number',
    'status',
    'type',
    'amount',
    'amount_with_tax',
    'hourly_rate',
    'due_date',
    'note',
    'filename',
  ];

  protected $searchable = [
    'number',
    'status',
  ];

  protected $sortable = [
    'client_company_id',
    'number',
    'status',
    'amount',
    'amount_with_tax',
    'due_date',
    'note',
    'created_at' => 'desc',
  ];

  protected $dates = ['due_date'];

  public function clientCompany(): BelongsTo
  {
    return $this->belongsTo(ClientCompany::class);
  }

  public function createdByUser(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  public function tasks(): HasMany
  {
    return $this->hasMany(Task::class);
  }

  public function isFixedAmount(): bool
  {
    return $this->type === InvoiceEnum::TYPE_FIXED_AMOUNT->value;
  }

  public static function getNextNumber(): string
  {
    $number = 0;
    $last = self::latest()->first();

    if ($last?->created_at->isCurrentYear()) {
      $number = (int) Str::substr($last->number, 4);
    }

    return (string) Str::of(++$number)
      ->padLeft(4, '0')
      ->prepend(today()->year);
  }
}
