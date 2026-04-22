<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

class ItemTest extends TestCase
{
    /**
     * A unit test for the item category relationship.
     *
     * @return void
     */
    public function test_category_relationship()
    {
        $item = new Item();

        $this->assertInstanceOf(BelongsTo::class, $item->category());
        $this->assertInstanceOf(Category::class, $item->category()->getRelated());
    }
}
