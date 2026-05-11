<?php
require_once __DIR__ . '/../includes/module_configs.php';
require_login('doctor');
$doctorId = current_user()['id'];
$config = ['role'=>'doctor','title'=>'Prescription Generator','active'=>'prescriptions','table'=>'prescriptions','singular'=>'Prescription','redirect'=>'doctor/prescriptions.php','query'=>"SELECT pr.*, p.name patient FROM prescriptions pr JOIN patients p ON p.id=pr.patient_id WHERE pr.doctor_id={$doctorId} ORDER BY pr.id DESC",'columns'=>['patient'=>'Patient','diagnosis'=>'Diagnosis','medicines'=>'Medicines','created_at'=>'Created'],'fields'=>['patient_id'=>['label'=>'Patient','type'=>'select','options'=>option_rows('SELECT id, name FROM patients ORDER BY name')],'doctor_id'=>['label'=>'Doctor ID','type'=>'number'],'diagnosis'=>['label'=>'Diagnosis','type'=>'textarea','cols'=>12],'medicines'=>['label'=>'Medicines','type'=>'textarea','cols'=>12],'notes'=>['label'=>'Doctor Notes','type'=>'textarea','cols'=>12]]];
render_crud_page($config);
?>
