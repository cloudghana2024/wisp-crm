<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('network_equipment', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->enum('type', ['ap', 'switch', 'router', 'bridge', 'ptp', 'gateway'])->default('ap');
            $table->uuid('site_id')->nullable();
            $table->foreign('site_id')->references('id')->on('sites')->onDelete('set null');
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('mac_address')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('management_ip')->nullable();
            $table->enum('status', ['online', 'offline', 'maintenance'])->default('online');
            $table->uuid('connected_to_id')->nullable();
            $table->foreign('connected_to_id')->references('id')->on('network_equipment')->onDelete('set null');
            $table->string('connected_port')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('network_equipment');
    }
};
