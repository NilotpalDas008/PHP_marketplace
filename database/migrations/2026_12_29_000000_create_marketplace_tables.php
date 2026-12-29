<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $t) {
            $t->id();
            $t->string('name');
        });
        Schema::create('states', function (Blueprint $t) {
            $t->id();
            $t->foreignId('country_id')->constrained();
            $t->string('name');
        });
        Schema::create('cities', function (Blueprint $t) {
            $t->id();
            $t->foreignId('state_id')->constrained();
            $t->string('name');
            $t->string('slug')->unique();
        });
        Schema::create('areas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('city_id')->constrained();
            $t->string('name');
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
        });
        Schema::create('subcategories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained();
            $t->string('name');
        });
        Schema::create('listings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->enum('type', ['product', 'service']);
            $t->string('name');
            $t->text('description');
            foreach (['category_id', 'subcategory_id', 'country_id', 'state_id', 'city_id', 'area_id'] as $col) {
                $t->foreignId($col)->constrained();
            }
            $t->decimal('price', 12, 2);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['listings', 'subcategories', 'categories', 'areas', 'cities', 'states', 'countries'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
