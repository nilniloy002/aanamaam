<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->string('template')->default('standard')->after('slug')->index();
            $table->string('hero_eyebrow')->nullable()->after('template');
            $table->string('hero_title')->nullable()->after('hero_eyebrow');
            $table->text('hero_intro')->nullable()->after('hero_title');
            $table->string('hero_image')->nullable()->after('hero_intro');
            $table->string('social_image')->nullable()->after('seo_description');
        });

        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location')->unique();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained()->cascadeOnDelete();
            $table->foreignId('page_id')->nullable()->constrained()->nullOnDelete();
            $table->string('label');
            $table->string('url')->nullable();
            $table->string('target')->default('_self');
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_visible')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('group')->default('general')->index();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('menus');

        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn(['template', 'hero_eyebrow', 'hero_title', 'hero_intro', 'hero_image', 'social_image']);
        });
    }
};
