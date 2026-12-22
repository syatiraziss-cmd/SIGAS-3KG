<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration {
    public function up(): void {
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin','penjual','pengantar') NOT NULL DEFAULT 'penjual'");
        Schema::table('sellers', fn (Blueprint $t) => $t->unsignedInteger('stock')->default(0)->after('status'));
        Schema::create('deliveries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('seller_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete(); // pengantar
            $t->unsignedInteger('qty');
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('deliveries');
        Schema::table('sellers', fn (Blueprint $t) => $t->dropColumn('stock'));
    }
};
