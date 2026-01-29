<?php
include "../config/db.php";
include "../includes/header.php";

$id=$_GET['id'];

$data=mysqli_fetch_assoc(
mysqli_query($conn,"SELECT * FROM patients WHERE id=$id")
);

$doctors=mysqli_query($conn,"SELECT * FROM doctors");

if(isset($_POST['update'])){
$name=$_POST['name'];
$diagnosis=$_POST['diagnosis'];
$doctor=$_POST['doctor'];

mysqli_query($conn,
"UPDATE patients SET 
patient_name='$name',
diagnosis='$diagnosis',
doctor_id='$doctor'
WHERE id=$id");

header("Location: list.php");
}
?>

<div class="card">
	<div class="p-3 border-bottom">
		<h3 class="mb-0">Edit Patient</h3>
	</div>
	<div class="card-body">
		<form method="post">
			<div class="row g-2">
				<div class="col-md-6">
					<input class="form-control" name="name" value="<?= htmlentities($data['patient_name']) ?>" required>
				</div>
				<div class="col-md-6">
					<input class="form-control" name="diagnosis" value="<?= htmlentities($data['diagnosis']) ?>" required>
				</div>
				<div class="col-12">
					<select class="form-control" name="doctor">
						<?php while($d=mysqli_fetch_assoc($doctors)){ ?>
							<option value="<?= $d['id'] ?>" <?= ($data['doctor_id']==$d['id'])?'selected':'' ?>><?= htmlentities($d['doctor_name']) ?></option>
						<?php } ?>
					</select>
				</div>
				<div class="col-12 d-flex gap-2 mt-2">
					<button name="update" class="btn btn-primary">Update</button>
					<a href="list.php" class="btn btn-secondary">Back</a>
				</div>
			</div>
		</form>
	</div>
</div>

<?php include "../includes/footer.php"; ?>
