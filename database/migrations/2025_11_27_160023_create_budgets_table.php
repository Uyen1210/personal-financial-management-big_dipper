<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('category');
            $table->decimal('limit_amount', 12, 2);
            $table->timestamps();

            $table->unique(['user_id', 'category']); // mỗi danh mục chỉ có 1 ngân sách
        });
    }

};
