<?php
include('adminheader.php');
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-center text-primary">Users Management</h2>
           </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="bg-dark text-white">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Aadhar Card</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Update</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require '../database.php';
                $query = "SELECT * FROM user";
                $results = mysqli_query($connection, $query);

                if ($results && mysqli_num_rows($results) > 0) {
                    while ($row = mysqli_fetch_object($results)) {
                        ?>
                        <tr>
                            <td><?php echo $row->user_id; ?></td>
                            <td><?php echo $row->user_Fullname; ?></td>
                            <td><?php echo $row->user_cnic; ?></td>
                            <td><?php echo $row->user_address; ?></td>
                            <td><?php echo $row->user_city; ?></td>
                            <td><?php echo $row->user_contact; ?></td>
                            <td><?php echo $row->user_email; ?></td>
                            <td>
                                <form action="updateuser.php" method="POST">
                                    <input type="hidden" name="userid" value="<?php echo $row->user_id; ?>"/>
                                    <button type="submit" name="update" class="btn btn-primary btn-sm">Update</button>
                                </form>
                            </td>
                            <td>
                                <form action="deleteuser.php" method="POST">
                                    <input type="hidden" name="userid" value="<?php echo $row->user_id; ?>"/>
                                    <button type="submit" name="delete" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user?');">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='9' class='text-center text-danger'>No users found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include('footer.php');
?>
