<?php
include "../config/db.php";
include "../includes/header.php";

$msg="";

if(isset($_POST['save'])){
 $name=$_POST['name'];
 $email=$_POST['email'];
 $phone=$_POST['phone'];
 $age=$_POST['age'];
 $gender=$_POST['gender'];
 $diagnosis=$_POST['diagnosis'];
 $doctor=$_POST['doctor'];

 // Email unique validation
 $check=mysqli_query($conn,"SELECT id FROM patients WHERE email='$email'");
 if(mysqli_num_rows($check)>0){
   $msg="Email already exists!";
 }elseif(!preg_match("/^[0-9]{10}$/",$phone)){
   $msg="Invalid phone number!";
 }else{
   mysqli_query($conn,"INSERT INTO patients 
   (patient_name,email,phone,age,gender,diagnosis,doctor_id)
   VALUES('$name','$email','$phone','$age','$gender','$diagnosis','$doctor')");
   $msg="Patient Added Successfully";
 }
}
$doctors=mysqli_query($conn,"SELECT * FROM doctors");
?>

<div class="card">
  <div class="p-3 border-bottom">
    <h3 class="mb-0">Add Patient</h3>
  </div>
  <div class="card-body">
    <?php if($msg){ $cls = (strpos($msg,'Successfully')!==false)?'success':'danger'; ?>
      <div class="alert alert-<?= $cls ?>"><?= htmlentities($msg) ?></div>
    <?php } ?>

    <form method="post">
      <div class="row g-2">
        <div class="col-md-6">
          <input class="form-control" name="name" placeholder="Patient Name" required>
        </div>
        <div class="col-md-6">
          <input class="form-control" name="email" placeholder="Email" required>
        </div>
        <div class="col-md-4">
          <input class="form-control" name="phone" placeholder="Phone" required>
        </div>
        <div class="col-md-4">
          <input class="form-control" name="age" placeholder="Age" required>
        </div>
        <div class="col-md-4">
          <select class="form-control" name="gender">
            <option>Male</option>
            <option>Female</option>
          </select>
        </div>

        <div class="col-12">
          <input class="form-control" name="diagnosis" placeholder="Diagnosis">
        </div>

        <div class="col-12">
          <select class="form-control" name="doctor">
            <?php while($d=mysqli_fetch_assoc($doctors)){ ?>
              <option value="<?= $d['id'] ?>"><?= htmlentities($d['doctor_name']) ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-12 d-flex gap-2 mt-2">
          <button name="save" class="btn btn-success">Save</button>
          <a href="list.php" class="btn btn-secondary">Back</a>
        </div>
      </div>
    </form>
  </div>
</div>

<?php include "../includes/footer.php"; ?>
