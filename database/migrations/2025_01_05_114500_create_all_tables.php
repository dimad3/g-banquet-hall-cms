<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAllTables extends Migration
{
    public function up()
    {
        Schema::create('gallery_images', function (Blueprint $table) {
            $table->increments('id');
            $table->string('path')->unique();
            $table->unsignedTinyInteger('order')->default(0);
            $table->timestamps();
        });

        Schema::create('menus', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title', 127);
            $table->string('title_ru', 127)->nullable();
            $table->string('title_en', 127)->nullable();
            $table->decimal('price', 5, 0)->nullable();
            $table->unsignedTinyInteger('order')->index()->default(0);
            $table->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('menu_id');
            $table->string('title');
            $table->string('title_ru')->nullable();
            $table->string('title_en')->nullable();
            $table->string('description', 511)->nullable();
            $table->string('description_ru', 511)->nullable();
            $table->string('description_en', 511)->nullable();
            $table->string('image', 511)->nullable();
            $table->unsignedTinyInteger('order')->index()->default(0);
            $table->timestamps();

            $table->foreign('menu_id')->references('id')->on('menus')->onDelete('CASCADE');
        });

        Schema::create('slider_images', function (Blueprint $table) {
            $table->increments('id');
            $table->string('path')->unique();
            $table->unsignedTinyInteger('order')->index()->default(0);
            $table->timestamps();
        });

        Schema::create('translations', function (Blueprint $table) {
            $table->increments('id');
            $table->string('base')->unique();
            $table->text('lv');
            $table->text('ru');
            $table->text('en');
            $table->unsignedSmallInteger('order')->index()->default(1000);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 63)->index();
            $table->string('email', 63)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('remember_token', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('translations');
        Schema::dropIfExists('slider_images');
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('menus');
        Schema::dropIfExists('gallery_images');
    }
}
