<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
class CajaService {
 public static function bloquear(): void { DB::table('caja_control')->where('id',1)->lockForUpdate()->first(); }
 public static function abierta() { return DB::table('cajas')->whereNull('cierre')->first(); }
 public static function resumen($c): array {
  if ($c->resumen) return json_decode($c->resumen,true);
  $v=DB::table('ventas')->where('caja_id',$c->id)->where('estado','completada');
  $r=[]; foreach(['efectivo','tarjeta','transferencia'] as $m) $r[$m]=(clone $v)->where('metodo_pago',$m)->sum('total');
  foreach(['ingreso','retiro'] as $m) $r[$m]=DB::table('caja_movimientos')->where('caja_id',$c->id)->where('tipo',$m)->sum('importe');
  $r['esperado']=round($c->fondo+$r['efectivo']+$r['ingreso']-$r['retiro'],2); return $r;
 }
}
