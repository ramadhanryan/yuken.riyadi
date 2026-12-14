<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('hero_kicker', 120)->nullable()->after('slug');
            $table->json('highlights')->nullable()->after('description');
            $table->text('spec_notes')->nullable()->after('highlights');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['hero_kicker', 'highlights', 'spec_notes']);
        });
    }
};
