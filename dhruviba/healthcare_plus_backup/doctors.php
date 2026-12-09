<?php
$doctors = [
    ["Dr. Olivia Martinez","WH-DC-001","Cardiology","Heart Specialist",10,200,"Unavailable"],
    ["Dr. Damian Sanchez","WH-PD-001","Pediatrics","Child Health",8,180,"Available"],
    ["Dr. Chloe Harrington","WH-DM-001","Dermatology","Skin Specialist",6,120,"Available"],
    ["Dr. Emily Smith","WH-GM-002","General Medicine","Routine Check-ups",7,162,"Unavailable"],
    ["Dr. Samuel Thompson","WH-CD-002","Cardiology","Heart Specialist",12,210,"Available"],
    ["Dr. Sarah Johnson","WH-PD-002","Pediatrics","Child Health",9,170,"Unavailable"],
    ["Dr. Luke Harrison","WH-DM-002","Dermatology","Skin Specialist",5,130,"Available"],
    ["Dr. Andrew Peterson","WH-IM-001","Internal Medicine","Internal Health",11,190,"Available"],
    ["Dr. William Carter","WH-PD-003","Pediatrics","Child Health",8,175,"Available"],
    ["Dr. Mark Wilson","WH-OR-001","Orthopedics","Bone Specialist",7,140,"Unavailable"],
    ["Dr. Thomas Brown","WH-NL-001","Neurology","Brain Specialist",11,155,"Available"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Doctors | Healthcare Plus</title>

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Arial,sans-serif;background:#eff7fa;color:#254b50}
.sidebar{width:240px;height:100vh;position:fixed;top:0;left:0;background:#087f83;padding:25px 15px}
.logo{text-align:center;color:white;font-size:21px;font-weight:bold;padding:15px 0 35px}
.sidebar a{display:block;color:white;text-decoration:none;padding:14px;margin-bottom:7px;border-radius:8px;font-size:14px}
.sidebar a:hover,.sidebar a.active{background:#29999a}
.main{margin-left:240px;padding:30px;min-width:0}
.header{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:25px}
.header h1{color:#087f83;font-size:28px;margin-bottom:7px}
.header p{color:#71868c;font-size:14px}
.admin{background:#ddf3f1;color:#087f83;padding:11px 17px;border-radius:25px;font-size:13px;font-weight:bold}
.panel{background:white;border-radius:14px;padding:22px;border:1px solid #e2ecee;box-shadow:0 4px 15px #254b5010}
.panel-top{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:20px}
.panel-top h2{font-size:19px;color:#254b50}
.search{padding:11px 14px;border:1px solid #dce8e9;border-radius:8px;outline:none;width:230px}
.search:focus{border-color:#087f83}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:850px}
th{background:#f0f8f8;color:#087f83;text-align:left;font-size:12px;padding:15px 12px;white-space:nowrap}
td{padding:14px 12px;border-bottom:1px solid #edf1f2;font-size:13px;white-space:nowrap}
tr:hover td{background:#f8fcfc}
.doctor{display:flex;align-items:center;gap:10px;font-weight:bold}
.avatar{width:34px;height:34px;border-radius:50%;background:#ddf3f1;display:grid;place-items:center;font-size:19px}
.id{color:#71868c}
.status{padding:6px 10px;border-radius:20px;font-size:11px;font-weight:bold}
.available{background:#ddf5f2;color:#087f83}
.unavailable{background:#ffeded;color:#d45b65}
.footer{text-align:center;color:#71868c;font-size:12px;margin-top:25px}
@media(max-width:750px){
.sidebar{position:relative;width:100%;height:auto;padding:12px}
.logo{padding:10px}
.sidebar a{display:inline-block;padding:10px}
.main{margin-left:0;padding:18px}
.header{align-items:flex-start;flex-direction:column}
.panel-top{align-items:flex-start;flex-direction:column}
.search{width:100%}
}
</style>
</head>

<body>

<aside class="sidebar">
<div class="logo">🏥 Healthcare Plus</div>
<a href="dashboard.php">📊 Dashboard</a>
<a href="services.php">🩺 Services</a>
<a href="doctors.php" class="active">👨‍⚕️ Doctors</a>
<a href="appointments.php">📅 Appointments</a>
<a href="patients.php">👥 Patients</a>
<a href="contact.php">📞 Contact</a>
<a href="logout.php">🚪 Logout</a>
</aside>

<main class="main">

<div class="header">
<div>
<h1>Doctors Management</h1>
<p>View complete information about hospital doctors.</p>
</div>
<div class="admin">Healthcare Admin</div>
</div>

<div class="panel">

<div class="panel-top">
<h2>👨‍⚕️ Doctors Details</h2>
<input type="text" id="search" class="search" placeholder="🔍 Search doctor...">
</div>

<div class="table-wrap">
<table id="dataTable">
<thead>
<tr>
<th>Doctor Name</th>
<th>Doctor ID</th>
<th>Department</th>
<th>Specialization</th>
<th>Experience</th>
<th>Patients</th>
<th>Availability</th>
</tr>
</thead>
<tbody>

<?php foreach($doctors as $d): ?>
<tr>
<td><div class="doctor"><span class="avatar">👨‍⚕️</span><?= htmlspecialchars($d[0]) ?></div></td>
<td class="id"><?= htmlspecialchars($d[1]) ?></td>
<td><?= htmlspecialchars($d[2]) ?></td>
<td><?= htmlspecialchars($d[3]) ?></td>
<td><?= (int)$d[4] ?> Years</td>
<td><?= (int)$d[5] ?></td>
<td>
<span class="status <?= $d[6]==='Available'?'available':'unavailable' ?>">
<?= htmlspecialchars($d[6]) ?>
</span>
</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>
</div>

<div class="footer">© <?= date('Y') ?> Healthcare Plus. All Rights Reserved.</div>
</main>

<script>
document.getElementById("search").addEventListener("input",function(){
let value=this.value.toLowerCase();
document.querySelectorAll("#dataTable tbody tr").forEach(row=>{
row.style.display=row.innerText.toLowerCase().includes(value)?"":"none";
});
});
</script>

<?php include_once __DIR__ . '/chatbot-widget.php'; ?>

</body>
</html>