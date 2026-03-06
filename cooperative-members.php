<?php
include 'commons/header.php';

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// Fetch members from database
$stmt = $pdo->query("SELECT * FROM members ORDER BY id DESC");
$members = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-5 bg-light">
    <div class="text-center mb-5">
        <h1 class="text-success fw-bold">Our Cooperative Members</h1>
        <p class="lead text-muted">Meet the passionate individuals driving our cooperative forward. Together, we are
            building a stronger agricultural future.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <?php
        // Example array of members - replace with database fetch if needed

        foreach ($members as $member) {
        ?>
        <div class="col-12 col-md-4 col-lg-3 text-center">
            <div class="card member-card shadow-sm border-0 rounded-3 h-100" data-bs-toggle="modal"
                data-bs-target="#memberModal" data-name="<?= $member['fullName']; ?>"
                data-image="uploads/members/<?= $member['picture']; ?>">

                <img src="uploads/members/<?= $member['picture']; ?>" class="card-img-top mt-3"
                    alt="<?= $member['fullName']; ?>" style="height:300px; object-fit:contain;">

                <div class="card-body">
                    <h6 class="card-title mb-0 fw-bold"><?= $member['fullName']; ?></h6>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>
<div class="modal fade" id="memberModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg rounded-4">

            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-center" id="memberName"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center pb-4">
                <img id="memberImage" src="" class="img-fluid rounded-3 shadow-sm"
                    style="max-height:450px; object-fit:cover;">
            </div>

        </div>
    </div>
</div>

<?php
include 'commons/footer.php';
?>