<?php include('partials/menu.php'); ?>

<!-- Main Content Section Starts -->
<div class="main-content">
    <div class="wrapper">
        <h1>Manage User</h1>

        <br />

        <?php 
            if(isset($_SESSION['delete']))
            {
                echo $_SESSION['delete'];
                unset($_SESSION['delete']);
            }
        ?>
        <br><br>

        <table class="tbl-full">
            <tr>
                <th>No.</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>No. WhatsApp</th>
                <th>Tanggal Daftar</th>
            </tr>

            <?php 
                $sql = "SELECT * FROM tbl_customer ORDER BY created_at DESC";
                $res = mysqli_query($conn, $sql);

                $sn = 1;

                if(mysqli_num_rows($res) > 0)
                {
                    while($row = mysqli_fetch_assoc($res))
{
    $id = $row['id_customer'];
    ?>
    <tr>
        <td><?php echo $sn++; ?>.</td>
        <td><?php echo $row['full_name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['phone_number']; ?></td>
        <td><?php echo date('d-m-Y', strtotime($row['created_at'])); ?></td>
    </tr>
    <?php

                    }
                }
                else
                {
                    echo "<tr><td colspan='6'>Belum ada user</td></tr>";
                }
            ?>
        </table>

    </div>
</div>
<!-- Main Content Section Ends -->

<?php include('partials/footer.php'); ?>
