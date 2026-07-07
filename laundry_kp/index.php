    <?php include('partials-front/menu.php'); ?>
        <section class="food-search text-center">
        <div class="container">
            
            <form action="<?php echo SITEURL; ?>food-search.php" method="POST">
                <input type="search" name="search" placeholder="Cari Sesuatu..." required>
                <input type="submit" name="submit" value="Search" class="btn btn-primary">
            </form>

        </div>
    </section>

    <section class="hero">
    <div class="container hero-wrapper">

        <div class="hero-left">
            <span class="hero-line"></span>
            <p class="hero-subtitle">SELAMAT DATANG DI</p>
            <h1 class="hero-title">
                Shafa<br>
                Laundry<br>
            </h1>
        </div>

        <div class="hero-right">
            <img src="images/logokp.jpg" class="hero-image" alt="Shaffa Laundry">
        </div>

    </div>
</section>

    <?php 
        if(isset($_SESSION['order']))
        {
            echo $_SESSION['order'];
            unset($_SESSION['order']);
        }
    ?>
<section class="about">
    <div class="container">

        <p class="about-subtitle">TENTANG SHAFA LAUNDRY</p>

        <h2 class="about-title">
            Tujuan Kami Yaitu Membuat Anda Malas Mencuci Sendiri,
            Biarkan Kami Saja Yang Rajin Melakukannya.
        </h2>

        <div class="about-cards">

            <div class="about-card">
                <div class="about-icon">
                    <i class="fa-solid fa-trophy"></i>
                </div>
                <h3>Profesional</h3>
                <p>
                    Pelayanan laundry ditangani oleh tenaga berpengalaman
                    dengan standar kerja profesional.
                </p>
            </div>

            <div class="about-card">
                <div class="about-icon">
                    <i class="fa-solid fa-shirt"></i>
                </div>
                <h3>Higienis</h3>
                <p>
                    Proses pencucian terpisah dan menggunakan deterjen
                    berkualitas tinggi.
                </p>
            </div>

            <div class="about-card">
                <div class="about-icon">
                    <i class="fa-solid fa-leaf"></i>
                </div>
                <h3>Fleksibilitas</h3>
                <p>
                    Jadwal fleksibel, layanan antar jemput, dan pilihan
                    paket sesuai kebutuhan Anda.
                </p>
            </div>

        </div>
    </div>
</section>
    <!-- CAtegories Section Starts Here -->
    <section class="categories">
        <div class="container">
            <h2 class="text-center">Pilihan Jasa</h2>

            <?php 
                //Create SQL Query to Display CAtegories from Database
                $sql = "SELECT * FROM tbl_category WHERE active='Yes' AND featured='Yes' LIMIT 3";
                //Execute the Query
                $res = mysqli_query($conn, $sql);
                //Count rows to check whether the category is available or not
                $count = mysqli_num_rows($res);

                if($count>0)
                {
                    //CAtegories Available
                    while($row=mysqli_fetch_assoc($res))
                    {
                        //Get the Values like id, title, image_name
                        $id = $row['id'];
                        $title = $row['title'];
                        $image_name = $row['image_name'];
                        ?>
                        
                        <a href="<?php echo SITEURL; ?>category-foods.php?category_id=<?php echo $id; ?>">
                            <div class="box-3 float-container">
                                <?php 
                                    //Check whether Image is available or not
                                    if($image_name=="")
                                    {
                                        //Display MEssage
                                        echo "<div class='error'>Foto Tidak Ditemukan</div>";
                                    }
                                    else
                                    {
                                        //Image Available
                                        ?>
                                        <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" alt="Pizza" class="img-responsive img-curve">
                                        <?php
                                    }
                                ?>
                                

                                <h3 class="float-text text-white"><?php echo $title; ?></h3>
                            </div>
                        </a>

                        <?php
                    }
                }
                else
                {
                    //Categories not Available
                    echo "<div class='error'>Kategori Tidak Ditemukan</div>";
                }
            ?>


            <div class="clearfix"></div>
        </div>
    </section>
    <!-- Categories Section Ends Here -->



   
    </section>
    <section class="partner">
    <h1>Kami Ada Untuk Menjadi Mitra Terbaik Anda</h1>

    <div class="gallery">
        <div class="item logo">
            <img src="images/logokp.jpg" alt="Logo">
        </div>

        <div class="item">
            <img src="images/daftar harga.png" alt="Pricelist">
        </div>

        <div class="item">
            <img src="images/galeri.jpg" alt="galeri">
        </div>

    </div>
</section>

 <!-- fOOD MEnu Section Starts Here -->
    <section class="food-menu">
        <div class="container">
            <h2 class="text-center">Produk</h2>

            <?php 
                //Display Foods that are Active
                $sql = "SELECT * FROM tbl_food WHERE active='Yes'";

                //Execute the Query
                $res=mysqli_query($conn, $sql);

                //Count Rows
                $count = mysqli_num_rows($res);

                //CHeck whether the foods are availalable or not
                if($count>0)
                {
                    //Foods Available
                    while($row=mysqli_fetch_assoc($res))
                    {
                        //Get the Values
                        $id = $row['id'];
                        $title = $row['title'];
                        $description = $row['description'];
                        $price = $row['price'];
                        $image_name = $row['image_name'];
                        ?>
                        
                        <div class="food-menu-box">
                            <div class="food-menu-img">
                                <?php 
                                    //CHeck whether image available or not
                                    if($image_name=="")
                                    {
                                        //Image not Available
                                        echo "<div class='error'>Foto Tidak Ditemukan</div>";
                                    }
                                    else
                                    {
                                        //Image Available
                                        ?>
                                        <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="Chicke Hawain Pizza" class="img-responsive img-curve">
                                        <?php
                                    }
                                ?>
                                
                            </div>

                            <div class="food-menu-desc">
                                <h4><?php echo $title; ?></h4>
                                <p class="food-price">Rp <?php echo number_format($price, 0, ',', '.'); ?></p>
                                <p class="food-detail">
                                    <?php echo $description; ?>
                                </p>
                                <br>

                                <a href="<?php echo SITEURL; ?>check-login.php?food_id=<?php echo $id; ?>" class="btn btn-primary">Order Sekarang</a>
                            </div>
                        </div>

                        <?php
                    }
                }
                else
                {
                    //Food not Available
                    echo "<div class='error'>Produk Tidak Ditemukan</div>";
                }
            ?>

            

            

            <div class="clearfix"></div>

            

        </div>

<div class="footer">
    <div class="container footer-grid">

        <!-- Logo -->
        <div class="footer-logo">
            <img src="images/logokp.jpg" alt="Shafa Laundry">
        </div>

        <!-- Informasi -->
        <div class="footer-info">
            <p class="address">
                Jl. Jend. Sudirman No.85, Kuningan, Kec. Kuningan,<br>
                Kabupaten Kuningan, Jawa Barat 45511
            </p>

            <ul class="contact">
                <li>WA : 085189106105</li>
                <li>IG : @shafa.laundry</li>
            </ul>

            <p class="hours">07.00 – 19.00 WIB</p>

            <a href="https://maps.app.goo.gl/iyqxxrF378xZBuEy5" class="btn-maps">Lihat Maps</a>
        </div>

        <!-- Sosial Media -->
        <div class="footer-social">
            <h3>Ikuti Kami</h3>
            <ul>
                <li><a href="https://www.instagram.com/shafa.laundry?igsh=YTVjOXV0amcxbWFn">Instagram</a></li>
                <li><a href="https://wa.me/6285189106105">Whatsapp</a></li>
            </ul>
        </div>

    </div>
</div>


    <?php include('partials-front/footer.php'); ?>