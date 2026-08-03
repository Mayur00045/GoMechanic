<?php
session_start(); // Move this to the very top before any output

include('adminheader.php');
require '../database.php';
?>

<div class="container mt-5">
    <h2 class="text-center text-primary mb-4">User Feedbacks</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="bg-dark text-white">
                <tr>
                    <th>S.No</th>
                    <th>User Name</th>
                    <th>Mechanic Name</th>
                    <th>Rating</th>
                    <th>Feedback</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sno = 1;
                $query = "SELECT *, DATE(feedback_date) as fbackdate FROM feedback 
                          INNER JOIN user ON user.user_id = feedback_user 
                          INNER JOIN professional ON mechanic_id = feedback_proffessional";
                $result = mysqli_query($connection, $query);

                if ($result) {
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_object($result)) {
                            ?>
                            <tr>
                                <td><?php echo $sno++; ?></td>
                                <td><?php echo htmlspecialchars($row->user_Fullname); ?></td>
                                <td><?php echo htmlspecialchars($row->mechanic_Fullname); ?></td>
                                <td>
                                    <?php 
                                    echo str_repeat('⭐', $row->rating) . " ({$row->rating} Stars)"; 
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($row->feedback_comments); ?></td>
                                <td><?php echo htmlspecialchars($row->fbackdate); ?></td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center text-danger'>No feedbacks found</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center text-danger'>" . mysqli_error($connection) . "</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include('footer.php');
?>
