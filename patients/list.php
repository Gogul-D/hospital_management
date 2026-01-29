<?php
include "../config/db.php";
include "../includes/header.php";

$search=$_GET['search'] ?? '';
$sort=$_GET['sort'] ?? '';
$page=$_GET['page'] ?? 1;

$limit=5;
$offset=($page-1)*$limit;

$where="";
if($search!=""){
 $where="WHERE patients.patient_name LIKE '%$search%' 
 OR patients.diagnosis LIKE '%$search%'";
}

$order="";
if($sort=="age_asc") $order="ORDER BY patients.age ASC";
if($sort=="age_desc") $order="ORDER BY patients.age DESC";
if($sort=="name_asc") $order="ORDER BY patients.patient_name ASC";
if($sort=="name_desc") $order="ORDER BY patients.patient_name DESC";

$query="SELECT patients.*, doctors.doctor_name 
FROM patients
LEFT JOIN doctors 
ON patients.doctor_id = doctors.id
$where $order
LIMIT $limit OFFSET $offset";

$data=mysqli_query($conn,$query);

$total=mysqli_fetch_assoc(
mysqli_query($conn,"SELECT COUNT(*) as total FROM patients $where")
)['total'];

$pages=ceil($total/$limit);
?>

<div class="card">
	<div class="d-flex justify-content-between align-items-center p-3 border-bottom">
		<h3 class="mb-0">Patients</h3>
		<div class="small muted">Total: <?= $total ?></div>
	</div>
	<div class="card-body">
		<form class="row mb-3 g-2" method="get">
			<div class="col-md-5">
				<input name="search" class="form-control" placeholder="Search Patient or Diagnosis" value="<?= htmlentities($search) ?>">
			</div>
			<div class="col-md-3">
				<select name="sort" class="form-control">
					<option value="">Sort By</option>
					<option value="age_asc" <?= ($sort=='age_asc')?'selected':'' ?>>Age Asc</option>
					<option value="age_desc" <?= ($sort=='age_desc')?'selected':'' ?>>Age Desc</option>
					<option value="name_asc" <?= ($sort=='name_asc')?'selected':'' ?>>Name A-Z</option>
					<option value="name_desc" <?= ($sort=='name_desc')?'selected':'' ?>>Name Z-A</option>
				</select>
			</div>
			<div class="col-md-4 d-flex gap-2">
				<button class="btn btn-primary">Apply</button>
				<a href="create.php" class="btn btn-success">Add Patient</a>
			</div>
		</form>

		<div class="table-responsive">
			<table class="table table-borderless align-middle">
				<thead>
					<tr class="table-light">
						<th>Name</th>
						<th>Email</th>
						<th>Age</th>
						<th>Gender</th>
						<th>Diagnosis</th>
						<th>Doctor</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
				<?php if(mysqli_num_rows($data)==0){ ?>
					<tr><td colspan="7" class="small muted">No patients found.</td></tr>
				<?php } ?>
				<?php while($row=mysqli_fetch_assoc($data)){ ?>
					<tr>
						<td><?= htmlentities($row['patient_name']) ?></td>
						<td><?= htmlentities($row['email']) ?></td>
						<td><?= htmlentities($row['age']) ?></td>
						<td><?= htmlentities($row['gender']) ?></td>
						<td><?= htmlentities($row['diagnosis']) ?></td>
						<td><?= htmlentities($row['doctor_name'] ?? 'Not Assigned') ?></td>
						<td>
							<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
							<a href="delete.php?id=<?= $row['id'] ?>" data-confirm="Delete this patient?" class="btn btn-danger btn-sm">Delete</a>
						</td>
					</tr>
				<?php } ?>
				</tbody>
			</table>
		</div>

		<nav aria-label="Patients pagination" class="mt-3">
			<ul class="pagination">
				<li class="page-item <?= ((int)$page <= 1)?'disabled':'' ?>">
					<a class="page-link" href="?page=<?= max(1,(int)$page-1) ?>&search=<?= urlencode($search) ?>&sort=<?= $sort ?>" aria-label="Previous">
						<span aria-hidden="true">&laquo;</span>
					</a>
				</li>
				<?php for($i=1;$i<=$pages;$i++){ ?>
				<li class="page-item <?= ($i==(int)$page)?'active':'' ?>">
					<a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&sort=<?= $sort ?>"><?= $i ?></a>
				</li>
				<?php } ?>
				<li class="page-item <?= ((int)$page >= $pages)?'disabled':'' ?>">
					<a class="page-link" href="?page=<?= min($pages,(int)$page+1) ?>&search=<?= urlencode($search) ?>&sort=<?= $sort ?>" aria-label="Next">
						<span aria-hidden="true">&raquo;</span>
					</a>
				</li>
			</ul>
		</nav>
	</div>
</div>

<?php include "../includes/footer.php"; ?>
