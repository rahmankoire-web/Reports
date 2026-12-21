<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class PortalController extends Controller {
 public function index(){
  $students=DB::table('students')->orderBy('id','desc')->limit(50)->get();
  $teachers=DB::table('teachers')->count(); $classes=DB::table('classes')->count();
  $attach=DB::table('attachments')->orderBy('id','desc')->limit(20)->get();
  return view('portal.index',compact('students','teachers','classes','attach'));
 }
 public function store(Request $r){
  $r->validate(['first_name'=>'required','last_name'=>'required','admission_no'=>'required']);
  DB::table('students')->insert(['first_name'=>$r->first_name,'last_name'=>$r->last_name,'admission_no'=>$r->admission_no,'gender'=>$r->gender,'phone'=>$r->phone,'guardian_name'=>$r->guardian_name,'status'=>'active','created_at'=>now(),'updated_at'=>now()]);
  return back()->with('ok','Student added!');
 }
 public function report($id){
  $s=DB::table('students')->where('id',$id)->first(); if(!$s) abort(404);
  $marks=DB::table('marks')->join('subjects','subjects.id','=','marks.subject_id')->where('marks.student_id',$id)->select('marks.*','subjects.name as subject')->get();
  $avg=$marks->avg('total')?:0;
  return view('portal.report',compact('s','marks','avg'));
 }
 public function attachment(Request $r){
  $r->validate(['student_id'=>'required','company'=>'required']);
  DB::table('attachments')->insert(['student_id'=>$r->student_id,'company'=>$r->company,'supervisor_name'=>$r->supervisor_name,'position'=>$r->position,'start_date'=>$r->start_date,'end_date'=>$r->end_date,'status'=>'pending','created_at'=>now(),'updated_at'=>now()]);
  return back()->with('ok','Attachment added!');
 }
}
