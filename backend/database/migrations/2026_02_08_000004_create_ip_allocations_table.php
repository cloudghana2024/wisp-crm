<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ip_allocations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('network_id');
            $table->foreign('network_id')->references('id')->on('ip_networks')->onDelete('cascade');
            $table->string('ip_address')->unique();
            $table->string('mac_address')->unique()->nullable();
            $table->enum('allocation_type', ['static', 'dhcp', 'reserved'])->default('static');
            $table->enum('status', ['allocated', 'available', 'reserved'])->default('available');
            $table->uuid('customer_id')->nullable();
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('set null');
            $table->string('device_type')->nullable();
            $table->string('device_brand')->nullable();
            $table->decimal('gps_latitude', 10, 8)->nullable();
            $table->decimal('gps_longitude', 11, 8)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('ip_allocations');
    }
};
