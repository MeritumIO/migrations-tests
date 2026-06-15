<?php

use Georgeff\Schema\Blueprint;
use Meritum\Migrations\SchemaInterface;
use Meritum\Migrations\MigrationInterface;

return new class implements MigrationInterface {
    public function up(SchemaInterface $schema): void
    {
        $schema->create('articles', function (Blueprint $blueprint) {
            $blueprint->uuid('id')->unique()->primary();
            $blueprint->uuid('user_id')->index();
            $blueprint->string('title');
            $blueprint->text('description')->nullable();
            $blueprint->text('content');
            $blueprint->timestamps();

            $blueprint->foreign('user_id')->references('id')->on('users')->onDelete('CASCADE');
        });
    }

    public function down(SchemaInterface $schema): void
    {
        $schema->dropIfExists('articles');
    }
};
