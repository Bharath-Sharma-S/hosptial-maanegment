<?php
require_once __DIR__ . '/../includes/layout.php';
require_login('admin');
hms_header('Analytics', 'analytics');
?>
<div class="chart-grid">
    <section class="glass-card p-3"><h2 class="h5">Revenue Trend</h2><canvas id="revenueChart" height="130"></canvas></section>
    <section class="glass-card p-3"><h2 class="h5">Lab Test Statistics</h2><canvas id="labChart" height="180"></canvas></section>
</div>
<div class="glass-card p-3 mt-3"><h2 class="h5">Advanced Filters</h2><div class="row g-3"><div class="col-md-3"><input class="form-control" type="date"></div><div class="col-md-3"><input class="form-control" type="date"></div><div class="col-md-3"><select class="form-select"><option>All Departments</option></select></div><div class="col-md-3"><button class="btn neon-btn w-100">Apply</button></div></div></div>
<script>document.addEventListener('DOMContentLoaded',()=>{renderLineChart('revenueChart',['Jan','Feb','Mar','Apr','May','Jun'],[{label:'Revenue',data:[12000,18000,21000,26000,31000,38500],borderColor:'#34f5a2',backgroundColor:'rgba(52,245,162,.14)',tension:.4,fill:true}]);renderDoughnutChart('labChart',['Pending','Completed','Delivered'],[12,48,22]);});</script>
<?php hms_footer(); ?>

