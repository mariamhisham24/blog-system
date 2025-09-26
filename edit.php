<section class="py-4">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Update User</h5>

      <form class="row g-3" action="?action=update" method="post">
        <input type="hidden" name="id" value="<?= $user['id'] ?>">

        <div class="col-md-12">
          <div class="form-floating">
            <input type="text" name="name" value="<?= $user['name'] ?>" class="form-control" id="floatingName" placeholder="User Name" required>
            <label for="floatingName">User Name</label>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-floating">
            <input type="email" name="email" value="<?= $user['email'] ?>" class="form-control" id="floatingEmail" placeholder="User Email" required>
            <label for="floatingEmail">User Email</label>
          </div>
        </div>

        <div class="col-md-6">
          <div class="form-floating">
            <input type="tel" name="phone" value="<?= $user['phone'] ?>" class="form-control" id="floatingPhone" placeholder="User Phone">
            <label for="floatingPhone">User Phone</label>
          </div>
        </div>

        <div class="col-md-4">
          <div class="form-floating mb-3">
            <select class="form-select" name="is_admin" id="floatingSelect" aria-label="Role">
              <option value="0" <?= $user['is_admin'] == 0 ? 'selected' : '' ?>>User</option>
              <option value="1" <?= $user['is_admin'] == 1 ? 'selected' : '' ?>>Admin</option>
            </select>
            <label for="floatingSelect">Role</label>
          </div>
        </div>

        <div class="col-12 text-center">
          <button type="submit" class="btn btn-primary">Update User</button>
          <a href="./users.php" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</section>
