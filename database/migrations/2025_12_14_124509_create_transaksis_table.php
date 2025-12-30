<?php

use App\Models\Mobil;
use App\Models\User;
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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(Mobil::class);
            $table->string('Nama')->nullable();
            $table->string('No_telp')->nullable();
            $table->string('Alamat')->nullable();
            $table->integer('Lama_sewa')->nullable();
            $table->date('Tanggal_pesan')->nullable();
            $table->bigInteger('Total')->nullable();
            $table->enum('Status', ['Menunggu Pembayaran', 'Sedang Disewa', 'Selesai', 'Dibatalkan'])->default('Menunggu Pembayaran');
            $table->timestamp('expired_at')->nullable();
            $table->string('qris_code')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
