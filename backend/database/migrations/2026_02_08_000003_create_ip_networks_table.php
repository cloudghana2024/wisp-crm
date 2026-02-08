<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ip_networks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('network_address');
            $table->integer('prefix_length');
            $table->string('subnet_mask');
            $table->string('gateway');
            $table->string('dns_primary')->nullable();
            $table->string('dns_secondary')->nullable();
            $table->integer('vlan_id')->nullable();
            $table->enum('network_type', ['customer', 'infrastructure', 'management'])->default('customer');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('ip_networks');
    }
};
