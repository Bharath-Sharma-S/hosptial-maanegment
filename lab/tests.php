<?php
require_once __DIR__ . '/../includes/crud.php';
$config=['role'=>'lab','title'=>'Lab Test Catalog','active'=>'tests','table'=>'lab_tests','singular'=>'Lab Test','redirect'=>'lab/tests.php','columns'=>['name'=>'Test','category'=>'Category','price'=>'Price','sample_type'=>'Sample','normal_range'=>'Normal Range'],'fields'=>['name'=>['label'=>'Test Name','required'=>true],'category'=>['label'=>'Category'],'price'=>['label'=>'Price','type'=>'number'],'sample_type'=>['label'=>'Sample Type'],'normal_range'=>['label'=>'Normal Range'],'status'=>['label'=>'Status','type'=>'select','options'=>['active'=>'Active','inactive'=>'Inactive']]]];
render_crud_page($config);
?>

