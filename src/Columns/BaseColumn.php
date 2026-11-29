<?php

declare(strict_types=1);

namespace RamonRietdijk\LivewireTables\Columns;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use RamonRietdijk\LivewireTables\Columns\Concerns\CanBeClickable;
use RamonRietdijk\LivewireTables\Columns\Concerns\CanBeCopied;
use RamonRietdijk\LivewireTables\Columns\Concerns\CanBeRaw;
use RamonRietdijk\LivewireTables\Columns\Concerns\HasFooter;
use RamonRietdijk\LivewireTables\Columns\Concerns\HasHeader;
use RamonRietdijk\LivewireTables\Columns\Concerns\HasSearch;
use RamonRietdijk\LivewireTables\Columns\Concerns\HasSorting;
use RamonRietdijk\LivewireTables\Columns\Concerns\HasValue;
use RamonRietdijk\LivewireTables\Columns\Concerns\HasVisibility;
use RamonRietdijk\LivewireTables\Concerns\CanBeComputed;
use RamonRietdijk\LivewireTables\Concerns\CanBeConfigured;
use RamonRietdijk\LivewireTables\Concerns\CanBeQualified;
use RamonRietdijk\LivewireTables\Concerns\CanBeSeen;
use RamonRietdijk\LivewireTables\Concerns\HasMetadata;
use RamonRietdijk\LivewireTables\Concerns\Makeable;

abstract class BaseColumn
{
    use CanBeClickable;
    use CanBeComputed;
    use CanBeConfigured;
    use CanBeCopied;
    use CanBeQualified;
    use CanBeRaw;
    use CanBeSeen;
    use HasFooter;
    use HasHeader;
    use HasMetadata;
    use HasSearch;
    use HasSorting;
    use HasValue;
    use HasVisibility;
    use Makeable;

    protected string $code;

    protected ?string $column;

    /** @phpstan-var view-string */
    protected string $view = 'livewire-table::columns.content.default';

    public function __construct(
        protected string $label,
        string|Closure|null $column = null,
        ?string $code = null
    ) {
        if (is_string($column)) {
            $this->column = $column;
            $this->code = $code ?? Str::of($column)->replace('.', '_')->toString();
        } else {
            $this->column = null;
            $this->code = $code ?? md5($label);
            $this->displayUsing($column);
            $this->computed();
        }

        $this->configure();
    }

    public function label(): string
    {
        return $this->label;
    }

    public function column(): ?string
    {
        return $this->column;
    }

    public function code(): string
    {
        return $this->code;
    }

    public function render(Model $model): mixed
    {
        $value = $this->resolveValue($model);

        return view($this->view, [
            'column' => $this,
            'model' => $model,
            'value' => $value,
        ]);
    }
}
