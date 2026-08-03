<?php
include('../database.php');
$msg= null;
session_start();
if(isset($_POST['submitfeedback'])){

		$userid = $_SESSION["user_id"];
			$jobid = $_POST['jobid'];
			$professionalid = $_POST['professionalid'];
			$rating = $_POST['rating'];
			$comments = $_POST['feedbackcomment'];
			$currentdatetime=date('Y-m-d H:i:s');
				$query="INSERT INTO  feedback VALUES ('','$jobid','$professionalid','$userid','$rating','$comments','$currentdatetime')";
				$results=mysqli_query($connection,$query);
					if($results){
						$msg="Your Feedback submited Successfull";
					}else{$msg=mysqli_error($connection);}
}
if(isset($msg))
{
	echo("<script>alert('".$msg."');window.location.replace('myrequest.php');</script>");
}
				$machid=$_GET['professional'];
				$jobid=$_GET['job'];
				$professionalName=null;
				$query="SELECT * FROM professional WHERE mechanic_id='$machid'";
				$results=mysqli_query($connection,$query);
					if($results){
						if(mysqli_num_rows($results)>0){
						while($row = mysqli_fetch_object($results))
						{
							$professionalName = $row->mechanic_Fullname;
						}
						}
					}


include('userheader.php');

?>
		<div class="registrationbox">
			<div class="comboprofessionaldata">
				<form method="post" action="">
				<h2>Give Feedback About Machanic</h2>
				<div class="selectcategory">
					<div class="registrationfirstdivision">
					<div class="myregistrationfirstdivision">
						<h5>Machanic Name:</h5>
						<input type="text" id="" name="professinal" value="<?php echo $professionalName; ?>" placeholder="Machanic Name" readonly>
						<input type="hidden" name="professionalid" value="<?php echo $machid; ?>" readonly>
						<input type="hidden" name="jobid" value="<?php echo $jobid; ?>" readonly>
					</div>
					<div class="myregistrationfirstdivision">
					<h5>Rating:</h5>
						<select name="rating">
							<option>1</option>
							<option>2</option>
							<option>3</option>
							<option>4</option>
							<option>5</option>
						</select>
					</div>
					<div class="myregistrationfirstdivision">
					<h5>Comments:</h5>
					<textarea name="feedbackcomment" id=""  rows="10"  placeholder="feedback comments">
					</textarea>
					</div>
					<input type="submit" value="Send Feedback" name="submitfeedback" id="loginbutton">
					</div>
				</div>
				</form>
			</div>
		</div>
<style>
/* Container Styling */
.registrationbox {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 15px;
    background-color: #f8f9fa;
}

.comboprofessionaldata {
    width: 100%;
    max-width: 600px;
    background: #fff;
    padding: 25px 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* Heading */
.comboprofessionaldata h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #2c3e50;
    font-size: 24px;
    font-weight: 600;
}

/* Form Group Styling */
.registrationfirstdivision {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.myregistrationfirstdivision h5 {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 6px;
    color: #34495e;
}

/* Inputs & Select */
input[type="text"],
input[type="hidden"],
select,
textarea {
    width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    outline: none;
    transition: border 0.3s, background 0.3s;
    background-color: #fafafa;
}

input[type="text"]:focus,
select:focus,
textarea:focus {
    border-color: #007bff;
    background-color: #fff;
}

/* Textarea */
textarea {
    resize: none;
}

/* Submit Button */
#loginbutton {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background-color: #007bff;
    color: #fff;
    font-size: 15px;
    cursor: pointer;
    transition: background 0.3s;
    margin-top: 15px;
}

#loginbutton:hover {
    background-color: #0056b3;
}

/* Responsive */
@media (max-width: 768px) {
    .comboprofessionaldata {
        padding: 20px;
    }

    .comboprofessionaldata h2 {
        font-size: 20px;
    }

    input[type="text"],
    select,
    textarea {
        font-size: 13px;
    }

    #loginbutton {
        font-size: 14px;
        padding: 10px;
    }
}
</style>

		<?php
include('footer.php');
?>