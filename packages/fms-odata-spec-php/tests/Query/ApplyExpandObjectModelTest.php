<?php

declare(strict_types=1);

namespace FmsOData\Spec\Tests\Query;

use FmsOData\Spec\Query\ApplyFilterTransformation;
use FmsOData\Spec\Query\ApplyOrderByTransformation;
use FmsOData\Spec\Query\ApplyTopTransformation;
use FmsOData\Spec\Query\ApplyTransformation;
use FmsOData\Spec\Query\CountAggregateExpression;
use FmsOData\Spec\Query\ExpandClause;
use FmsOData\Spec\Query\ExpandOptions;
use FmsOData\Spec\Query\OrderByClause;
use FmsOData\Spec\Query\SortDirection;
use PHPUnit\Framework\TestCase;

/** Tests for the FMS 26.1.1 $apply and expand object models. */
final class ApplyExpandObjectModelTest extends TestCase
{
    public function testCountAggregateExpression(): void
    {
        $count = new CountAggregateExpression('RecordCount');

        self::assertSame('RecordCount', $count->alias);
        self::assertSame('$count', $count->function);
    }

    public function testChainTransformationsConstruct(): void
    {
        $filter = new ApplyFilterTransformation('Total gt 100');
        $orderby = new ApplyOrderByTransformation([new OrderByClause('Total', SortDirection::DESC)]);
        $top = new ApplyTopTransformation(5);

        self::assertSame('filter', $filter->type());
        self::assertSame('orderby', $orderby->type());
        self::assertSame('top', $top->type());
        self::assertSame(3, ApplyTransformation::DOCUMENTED_MAX_TRANSFORMATIONS);
    }

    public function testRecursiveExpandClause(): void
    {
        $leaf = new ExpandClause('grandchildren');
        $child = new ExpandClause(
            'children',
            new ExpandOptions(
                count: true,
                expand: [$leaf],
                orderby: [new OrderByClause('name')],
            ),
        );

        self::assertNotNull($child->options);
        self::assertTrue($child->options->count);
        self::assertSame([$leaf], $child->options->expand);
    }
}
