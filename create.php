<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><?= isset($user) ? 'Update User' : 'Create New User' ?></h5>

        <form class="row g-3" action="?action=<?= isset($user) ? 'update' : 'store' ?>" method="post">
            <?php if (isset($user)): ?>
                <input type="hidden" name="id" value="<?= $user['id'] ?>">
            <?php endif; ?>

            <div class="col-md-6">
                <div class="form-floating">
                    <input type="text" name="name" class="form-control" id="floatingName" placeholder="User Name" value="<?= $user['name'] ?? '' ?>" required>
                    <label for="floatingName">User Name</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-floating">
                    <input type="email" name="email" class="form-control" id="floatingEmail" placeholder="User Email" value="<?= $user['email'] ?? '' ?>" required>
                    <label for="floatingEmail">User Email</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-floating">
                    <input type="tel" name="phone" class="form-control" id="floatingPhone" placeholder="User Phone" value="<?= $user['phone'] ?? '' ?>">
                    <label for="floatingPhone">User Phone</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-floating mb-3">
                    <select class="form-select" name="is_admin" id="floatingSelect" aria-label="Role">
                        <option value="0" <?= (isset($user) && $user['is_admin'] == 0) ? 'selected' : '' ?>>User</option>
                        <option value="1" <?= (isset($user) && $user['is_admin'] == 1) ? 'selected' : '' ?>>Admin</option>
                    </select>
                    <label for="floatingSelect">Role</label>
                </div>
            </div>

            <div class="col-12 text-center">
                <button type="submit" class="btn btn-primary"><?= isset($user) ? 'Update User' : 'Create User' ?></button>
                <?php if (isset($user)): ?>
                    <a href="./users.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>
