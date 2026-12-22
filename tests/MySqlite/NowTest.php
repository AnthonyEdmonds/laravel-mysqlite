<?php

namespace AnthonyEdmonds\LaravelMySqlite\Tests\MySqlite;

use AnthonyEdmonds\LaravelMySqlite\MySqlite;
use AnthonyEdmonds\LaravelMySqlite\Tests\TestCase;

class NowTest extends TestCase
{
    public function testCreatesMySqlDateFormat(): void
    {
        $this->asMySql();

        $this->assertQueryExpression(
            'NOW()',
            MySqlite::now(),
        );
    }

    public function testAppendsMySqlAs(): void
    {
        $this->asMySql();

        $this->assertQueryExpression(
            'NOW() AS my_alias',
            MySqlite::now('my_alias'),
        );
    }

    public function testCreatesSqliteDateFormat(): void
    {
        $this->asSqlite();

        $this->assertQueryExpression(
            'STRFTIME(\'%Y-%m-%d %H-%M-%S\', \'now\')',
            MySqlite::now(),
        );
    }

    public function testAppendsSqliteAs(): void
    {
        $this->asSqlite();

        $this->assertQueryExpression(
            'STRFTIME(\'%Y-%m-%d %H-%M-%S\', \'now\') AS my_alias',
            MySqlite::now('my_alias'),
        );
    }
}
