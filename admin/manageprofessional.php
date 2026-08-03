<?php
include('adminheader.php');
?>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-dark">Mechanic Management</h2>
        <a href="workerregistration.php" class="btn btn-primary">Add New</a>
    </div>
    <div class="card shadow-lg border-0 rounded-lg">
        <div class="card-body">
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
                            <th>Service Type</th>
                            <th>Status</th>
                            <th>Update</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        require '../database.php';
                        $query = "SELECT * FROM professional";
                        $results = mysqli_query($connection, $query);
                        if ($results) {
                            if (mysqli_num_rows($results) > 0) {
                                while ($row = mysqli_fetch_object($results)) {
                                    echo "<tr>";
                                    echo "<td>{$row->mechanic_id}</td>";
                                    echo "<td>{$row->mechanic_Fullname}</td>";
                                    echo "<td>{$row->mechanic_cnic}</td>";
                                    echo "<td>{$row->mechanic_address}</td>";
                                    echo "<td>{$row->mechanic_city}</td>";
                                    echo "<td>{$row->mechanic_contact}</td>";
                                    echo "<td>{$row->mechanic_email}</td>";
                                    echo "<td>" . (!empty($row->mechanic_type) ? $row->mechanic_type : '<span class="text-muted">N/A</span>') . "</td>";
                                    echo "<td>{$row->status}</td>";
                                    echo "<td>";
                                    echo "<form action='updatemechinics.php' method='POST'>";
                                    echo "<input type='hidden' name='mech_id' value='{$row->mechanic_id}'/>";
                                    echo "<button type='submit' name='update' class='btn btn-warning btn-sm'>Update</button>";
                                    echo "</td>";
                                    echo "<td>";
                                    echo "<button type='submit' name='delete' class='btn btn-danger btn-sm' onClick='return confirm(\"Are you sure you want to delete?\")'>Delete</button>";
                                    echo "</form>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php
include('footer.php');
?>