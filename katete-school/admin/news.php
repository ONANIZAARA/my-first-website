<?php
include("admin/config.php");
include("includes/header.php");
?>

<div class="container mt-5 mb-5">

    <h1 class="text-center mb-4">School News</h1>

    <div class="row">

    <?php

    $result = mysqli_query($conn,"SELECT * FROM news ORDER BY created_at DESC");

    if(mysqli_num_rows($result)>0){

        while($row=mysqli_fetch_assoc($result)){

    ?>

    <div class="col-md-6 mb-4">

        <div class="card shadow">

            <div class="card-body">

                <h3><?php echo htmlspecialchars($row['title']); ?></h3>

                <small class="text-muted">

                    <?php echo date("d M Y",strtotime($row['created_at'])); ?>

                </small>

                <hr>

                <p>

                    <?php echo nl2br(htmlspecialchars($row['summary'])); ?>

                </p>

                <a href="news-details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">

                    Read More

                </a>

            </div>

        </div>

    </div>

    <?php

        }

    }else{

        echo "<h4 class='text-center'>No news available.</h4>";

    }

    ?>

    </div>

</div>

<?php
include("includes/footer.php");
?>