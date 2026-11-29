<?php
namespace App\Http\Controllers;
use App\Services\CajaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class CajaController extends Controller {
 const DEN=[100000,50000,20000,10000,5000,2000,1000,500,200,100];
 private function fallo($m){throw ValidationException::withMessages(['caja'=>$m]);}
 public function index(){
  $caja=CajaService::abierta(); $resumen=$caja?CajaService::resumen($caja):null;
  $historial=DB::table('cajas')->whereNotNull('cierre')->orderByDesc('fecha')->paginate(15);
  $sinCaja=DB::table('ventas')->whereNull('caja_id')->where('estado','completada')->whereDate('fecha_venta',now()->toDateString())->sum('total');
  $movimientos=$caja?DB::table('caja_movimientos')->where('caja_id',$caja->id)->orderByDesc('id')->get():collect();
  return view('caja.index',compact('caja','resumen','historial','sinCaja','movimientos'));
 }
 public function abrir(Request $r){
  $d=$r->validate(['fondo'=>'required|numeric|min:0|max:999999999|decimal:0,2','notas'=>'nullable|string|max:1000']);
  DB::transaction(function()use($r,$d){CajaService::bloquear(); $n=now();
   if(CajaService::abierta()||DB::table('cajas')->where('fecha',$n->toDateString())->exists()) $this->fallo('Ya existe una caja abierta o un corte para hoy.');
   DB::table('cajas')->insert(['fecha'=>$n->toDateString(),'apertura'=>$n,'usuario_id'=>$r->user()->id,'fondo'=>$d['fondo'],'notas'=>$d['notas']??null,'created_at'=>$n,'updated_at'=>$n]);
  },3); return back()->with('exito','Caja abierta correctamente.');
 }
 public function movimiento(Request $r){
  $d=$r->validate(['tipo'=>'required|in:ingreso,retiro','importe'=>'required|numeric|min:0.01|max:999999999|decimal:0,2','motivo'=>'required|string|max:255']);
  DB::transaction(function()use($r,$d){CajaService::bloquear(); $c=CajaService::abierta(); if(!$c||$c->fecha!==now()->toDateString())$this->fallo('No hay caja abierta para hoy.');
   if($d['tipo']==='retiro'&&$d['importe']>CajaService::resumen($c)['esperado'])$this->fallo('El retiro supera el efectivo esperado.');
   DB::table('caja_movimientos')->insert($d+['caja_id'=>$c->id,'usuario_id'=>$r->user()->id,'created_at'=>now(),'updated_at'=>now()]);
  },3);return back()->with('exito','Movimiento registrado.');
 }
 public function cerrar(Request $r){
  $rules=['notas'=>'nullable|string|max:1000','arqueo'=>'required|array']; foreach(self::DEN as $d)$rules['arqueo.'.$d]='required|integer|min:0|max:100000'; $v=$r->validate($rules);
  DB::transaction(function()use($r,$v){CajaService::bloquear();$c=CajaService::abierta();if(!$c)$this->fallo('No hay caja abierta.');$s=CajaService::resumen($c);$cent=0;$a=[];foreach(self::DEN as $d){$a[$d]=(int)$v['arqueo'][$d];$cent+=$d*$a[$d];}
   DB::table('cajas')->where('id',$c->id)->update(['cierre'=>now(),'cerrado_por'=>$r->user()->id,'esperado'=>$s['esperado'],'contado'=>$cent/100,'arqueo'=>json_encode($a),'resumen'=>json_encode($s),'notas_cierre'=>$v['notas']??null,'updated_at'=>now()]);
  },3);return back()->with('exito','Corte registrado correctamente.');
 }
 public function show($id){$caja=DB::table('cajas')->where('id',$id)->whereNotNull('cierre')->first();abort_unless($caja,404);$resumen=CajaService::resumen($caja);return view('caja.show',compact('caja','resumen'));}
}
