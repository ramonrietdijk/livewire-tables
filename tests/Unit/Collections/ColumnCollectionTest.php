<?php

declare(strict_types=1);

namespace RamonRietdijk\LivewireTables\Tests\Unit\Collections;

use PHPUnit\Framework\Attributes\Test;
use RamonRietdijk\LivewireTables\Collections\ColumnCollection;
use RamonRietdijk\LivewireTables\Columns\Column;
use RamonRietdijk\LivewireTables\Tests\TestCase;

final class ColumnCollectionTest extends TestCase
{
    #[Test]
    public function it_can_find_many_columns(): void
    {
        $items = [
            Column::make('Column', 'column', 'a'),
            Column::make('Column', 'column', 'b'),
            Column::make('Column', 'column', 'c'),
        ];

        $collection = ColumnCollection::make($items);

        $this->assertCount(2, $collection->findMany(['a', 'b']));
        $this->assertCount(1, $collection->findMany(['c', 'd']));
        $this->assertCount(0, $collection->findMany(['e', 'f']));
    }

    #[Test]
    public function it_can_get_searchable_columns(): void
    {
        $items = [
            Column::make('Column', 'column')->searchable(),
        ];

        $collection = ColumnCollection::make($items);

        $this->assertCount(1, $collection->searchable());
        $this->assertCount(0, $collection->searchable(false));
    }

    #[Test]
    public function it_can_get_sortable_columns(): void
    {
        $items = [
            Column::make('Column', 'column')->sortable(),
        ];

        $collection = ColumnCollection::make($items);

        $this->assertCount(1, $collection->sortable());
        $this->assertCount(0, $collection->sortable(false));
    }

    #[Test]
    public function it_can_get_computed_columns(): void
    {
        $items = [
            Column::make('Column', 'column')->computed(),
        ];

        $collection = ColumnCollection::make($items);

        $this->assertCount(1, $collection->computed());
        $this->assertCount(0, $collection->computed(false));
    }

    #[Test]
    public function it_can_get_visible_columns(): void
    {
        $items = [
            Column::make('Column', 'column')->visible(),
        ];

        $collection = ColumnCollection::make($items);

        $this->assertCount(1, $collection->visible());
        $this->assertCount(0, $collection->visible(false));
    }

    #[Test]
    public function it_can_get_all_column_names(): void
    {
        $items = [
            Column::make('Column', 'column'),
        ];

        $collection = ColumnCollection::make($items);

        $this->assertSame([
            'column',
        ], $collection->columns());
    }

    #[Test]
    public function it_can_get_all_column_codes(): void
    {
        $items = [
            Column::make('Column', 'column'),
        ];

        $collection = ColumnCollection::make($items);

        $this->assertSame([
            'column',
        ], $collection->codes());
    }
}
