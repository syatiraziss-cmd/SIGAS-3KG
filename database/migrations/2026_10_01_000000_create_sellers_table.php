<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->enum('role', ['admin', 'penjual'])->default('penjual');
        });
        Schema::create('sellers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('address');
            $t->string('area', 80);
            $t->decimal('lat', 10, 7);
            $t->decimal('lng', 10, 7);
            $t->string('phone', 20)->nullable();
            $t->enum('status', ['tersedia', 'terbatas', 'habis'])->default('habis');
            $t->timestamp('stock_updated_at')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('sellers');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
