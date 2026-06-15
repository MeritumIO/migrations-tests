<?php

use Georgeff\Schema\Blueprint;
use Meritum\Migrations\SchemaInterface;
use Meritum\Migrations\MigrationInterface;

return new class implements MigrationInterface {
    public function up(SchemaInterface $schema): void
    {
        $schema->alter('users', function (Blueprint $blueprint) {
            $blueprint->string('name')->nullable();
            $blueprint->string('surname')->nullable();
        });
    }

    public function down(SchemaInterface $schema): void
    {
        $schema->alter('users', function (Blueprint $blueprint) {
            $blueprint->dropColumn('name');
            $blueprint->dropColumn('surname');
        });
    }
};

