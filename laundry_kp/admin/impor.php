<?php
include('partials/menu.php');

if(isset($_POST['import']))
{
    if(isset($_FILES['file']) && $_FILES['file']['error'] == 0)
    {
        $file = $_FILES['file']['tmp_name'];

        if(($handle = fopen($file, "r")) !== FALSE)
        {
            $row = 0;
            $success = 0;

            while(($data = fgetcsv($handle, 1000, ";")) !== FALSE)
            {
                // Skip Header
                if($row == 0)
                {
                    $row++;
                    continue;
                }

                // Skip jika kolom kurang dari 9
                if(count($data) < 9)
                {
                    continue;
                }

                $title = mysqli_real_escape_string(
                    $conn,
                    trim($data[0])
                );

                $price = str_replace(',', '.', trim($data[1]));
                $qty   = str_replace(',', '.', trim($data[2]));

                $order_date = trim($data[3]);

                $date = date_create($order_date);

                if($date)
                {
                    $order_date = date_format(
                        $date,
                        'Y-m-d H:i:s'
                    );
                }
                else
                {
                    continue;
                }

                $status = mysqli_real_escape_string(
                    $conn,
                    trim($data[4])
                );

                $customer_name = mysqli_real_escape_string(
                    $conn,
                    trim($data[5])
                );

                $customer_contact = mysqli_real_escape_string(
                    $conn,
                    trim($data[6])
                );

                $customer_email = mysqli_real_escape_string(
                    $conn,
                    trim($data[7])
                );

                $customer_address = mysqli_real_escape_string(
                    $conn,
                    trim($data[8])
                );

                $total = $price * $qty;

                $sql = "
                INSERT INTO tbl_order
                (
                    title,
                    price,
                    qty,
                    total,
                    order_date,
                    status,
                    customer_name,
                    customer_contact,
                    customer_email,
                    customer_address
                )
                VALUES
                (
                    '$title',
                    '$price',
                    '$qty',
                    '$total',
                    '$order_date',
                    '$status',
                    '$customer_name',
                    '$customer_contact',
                    '$customer_email',
                    '$customer_address'
                )
                ";

                $result = mysqli_query($conn, $sql);

                if($result)
                {
                    $success++;
                }
                else
                {
                    echo "<h3>MYSQL ERROR</h3>";
                    echo mysqli_error($conn);

                    echo "<br><br>";

                    echo "<h3>QUERY</h3>";
                    echo "<pre>";
                    echo htmlspecialchars($sql);
                    echo "</pre>";

                    exit();
                }
            }

            fclose($handle);

            $_SESSION['import'] =
            "<div class='success'>
            Berhasil import $success data transaksi.
            </div>";

            header("Location: manage-order.php");
            exit();
        }
        else
        {
            echo "<div class='error'>File tidak dapat dibuka.</div>";
        }
    }
    else
    {
        echo "<div class='error'>Pilih file CSV terlebih dahulu.</div>";
    }
}
?>

<div class="main-content">
    <div class="wrapper">

        <h1>Import Data Order</h1>

        <br><br>

        <?php
        if(isset($_SESSION['import']))
        {
            echo $_SESSION['import'];
            unset($_SESSION['import']);
        }
        ?>

        <form method="POST" enctype="multipart/form-data">

            <table class="tbl-30">

                <tr>
                    <td>Pilih File CSV</td>
                    <td>
                        <input
                            type="file"
                            name="file"
                            accept=".csv"
                            required
                        >
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input
                            type="submit"
                            name="import"
                            value="Import Data"
                            class="btn-primary"
                        >
                    </td>
                </tr>

            </table>

        </form>

    </div>
</div>

<?php include('partials/footer.php'); ?>