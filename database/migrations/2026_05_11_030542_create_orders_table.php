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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->string('no_pesanan');

            $table->foreignId('customer_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('koki_id')
                ->nullable()
                ->constrained('kokis')
                ->onDelete('set null');

            $table->enum('jenis_pesanan', [
                'online',
                'dine_in'
            ]);

            $table->string('no_meja')->nullable();

            $table->enum('status', [
                'waiting',
                'diproses',
                'siap_disajikan',
                'diantar',
                'selesai'
            ])->default('waiting');

            $table->integer('total_harga')->default(0);

            $table->date('tanggal_pesanan');

            $table->timestamp('selesai_pada')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};