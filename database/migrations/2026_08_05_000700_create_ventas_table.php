<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('cliente_id')
                ->nullable()
                ->constrained('clientes')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('usuario_id')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('folio', 30)->unique();
            $table->dateTime('fecha_venta');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('impuesto', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('pago_recibido', 12, 2)->default(0);
            $table->decimal('cambio', 12, 2)->default(0);
            $table->string('metodo_pago', 30)->default('efectivo');
            $table->string('estado', 20)->default('completada');
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->index('fecha_venta');
            $table->index('estado');
            $table->index('metodo_pago');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};