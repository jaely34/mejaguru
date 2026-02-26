<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->enum('category', ['ide_fitur', 'lapor_bug', 'lainnya']);
            $table->string('satisfaction');
            $table->text('content');
            $table->integer('upvotes')->default(0);
            $table->enum('status', ['tahap_diskusi', 'sedang_dikerjakan', 'selesai'])->default('tahap_diskusi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};
