<?php
public function up(): void{

Schema::create('students', function (Blueprint $table) {
$table->id(); 
id del estudiante
$table->integer('stu_id')->primary();
$incrementing =false; 
Nombre
 $table->string('stu_firstname', 100); 
 Apellidos
 $table->string('stu_lastname', 100);
 Fecha de Nacimiento
 $table->date('stu_birthdate');
 Fecha de Matrícula
 $table->date('stu_enrollment_date');
 Marcas de tiempo de Laravel
 $table->timestamps();  

 });
}

 public function down(): void
{
    Schema::table('students', function (Blueprint $table) {
        Nota media del estudiante
        $table->average_grade('decimal',4,2));
    };


