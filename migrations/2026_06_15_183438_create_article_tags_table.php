<?php

use Georgeff\Schema\Blueprint;
use Meritum\Migrations\SchemaInterface;
use Meritum\Migrations\MigrationInterface;

return new class implements MigrationInterface {
    public function up(SchemaInterface $schema): void
    {
        $schema->create('article_tags', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->uuid('article_id')->index();
            $blueprint->uuid('tag_id')->index();

            $blueprint->foreign('article_id')->references('id')->on('articles')->onDelete('CASCADE');
            $blueprint->foreign('tag_id')->references('id')->on('tags')->onDelete('CASCADE');
        });
    }

    public function down(SchemaInterface $schema): void
    {
        $schema->dropIfExists('article_tags');
    }
};
