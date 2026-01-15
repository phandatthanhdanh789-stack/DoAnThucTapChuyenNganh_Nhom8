<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::table('cart_items', function (Blueprint $table) {

        $table->foreignId('user_id')
            ->after('id')
            ->constrained()
            ->cascadeOnDelete();

        $table->foreignId('san_pham_id')
            ->after('user_id')
            ->constrained('san_pham')
            ->cascadeOnDelete();

        $table->integer('quantity')->default(1);

    });
}

public function down(): void
{
    Schema::table('cart_items', function (Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropForeign(['san_pham_id']);
        $table->dropColumn(['user_id', 'san_pham_id', 'quantity']);
    });
}

};
