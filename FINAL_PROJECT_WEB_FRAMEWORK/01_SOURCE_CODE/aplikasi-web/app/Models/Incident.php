<?php

namespace App\Models;

use App\Services\PriorityService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Incident extends Model
{
    public const STATUSES = [
        'NEW REGISTERED', 'RCA PROCESS', 'CA/PA EXECUTION',
        'MONITORING RESULT', 'RISK CLOSED', 'RISK CANCELED',
    ];

    public const FINISHED_STATUSES = ['RISK CLOSED', 'RISK CANCELED'];

    protected $fillable = [
        'source_serial_no', 'mto_no', 'plant', 'tag_number', 'asset_id', 'title', 'component',
        'failure_mechanism', 'status', 'occurred_on', 'downtime_hours', 'actual_loss_kusd',
        'pre_risk', 'description', 'user_id',
    ];

    protected function casts(): array
    {
        return [
            'occurred_on' => 'date',
            'downtime_hours' => 'float',
            'actual_loss_kusd' => 'float',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function actions(): HasMany
    {
        return $this->hasMany(Action::class);
    }

    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class);
    }

    public function priority(): array
    {
        return PriorityService::evaluate($this);
    }

    public function scopeOpen($query)
    {
        return $query->whereNotIn('status', self::FINISHED_STATUSES);
    }
}
