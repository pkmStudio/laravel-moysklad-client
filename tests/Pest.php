<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Redis;
use PkmStudio\MoySkladClient\Tests\TestCase;

pest()->extend(TestCase::class)->in(__DIR__);

/**
 * Заменяет Redis::throttle()/Redis::funnel() на фейковый builder, который сразу отдаёт слот
 * (или отказывает, если $granted=false). Реальный Redis для unit-тестов транспорта не нужен.
 */
function fakeRedisThrottle(bool $granted = true): void
{
    $builder = new class($granted)
    {
        public function __construct(private readonly bool $granted) {}

        public function allow($n)
        {
            return $this;
        }

        public function every($n)
        {
            return $this;
        }

        public function limit($n)
        {
            return $this;
        }

        public function block($n)
        {
            return $this;
        }

        public function then(callable $success, callable $failure)
        {
            return $this->granted ? $success() : $failure();
        }
    };

    Redis::shouldReceive('throttle')->andReturn($builder);
    Redis::shouldReceive('funnel')->andReturn($builder);
}
