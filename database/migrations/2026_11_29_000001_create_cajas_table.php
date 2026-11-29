<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void {
  Schema::create('caja_control', function(Blueprint $t){ $t->id(); });
  DB::table('caja_control')->insert(['id'=>1]);
  Schema::create('cajas', function(Blueprint $t){
   $t->id(); $t->date('fecha')->unique();
   $t->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
   $t->foreignId('cerrado_por')->nullable()->constrained('users')->restrictOnDelete();
   $t->dateTime('apertura'); $t->dateTime('cierre')->nullable();
   $t->decimal('fondo',14,2); $t->decimal('esperado',14,2)->nullable();
   $t->decimal('contado',14,2)->nullable(); $t->json('arqueo')->nullable(); $t->json('resumen')->nullable();
   $t->text('notas')->nullable(); $t->text('notas_cierre')->nullable(); $t->timestamps();
  });
  Schema::create('caja_movimientos', function(Blueprint $t){
   $t->id(); $t->foreignId('caja_id')->constrained('cajas')->restrictOnDelete();
   $t->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
   $t->string('tipo',15); $t->decimal('importe',14,2); $t->string('motivo',255); $t->timestamps();
  });
  Schema::table('ventas',function(Blueprint $t){$t->foreignId('caja_id')->nullable()->constrained('cajas')->restrictOnDelete();});
 }
 public function down(): void {
  Schema::table('ventas',function(Blueprint $t){$t->dropConstrainedForeignId('caja_id');});
  Schema::dropIfExists('caja_movimientos'); Schema::dropIfExists('cajas'); Schema::dropIfExists('caja_control');
 }
};
