<?php

namespace Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Grammars\SQLiteGrammar;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Fluent;

abstract class DatabaseTestCase extends TestCase
{
    protected function configureSqliteFulltextSupport()
    {
        $connection = DB::connection();

        if ($connection->getDriverName() !== 'sqlite') {
            return;
        }

        $connection->setSchemaGrammar(new class($connection) extends SQLiteGrammar
        {
            public function compileFulltext(Blueprint $blueprint, Fluent $command)
            {
                return null;
            }
        });
    }
}
