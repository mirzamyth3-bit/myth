<h1>Applications</h1>
<a href="index.php?page=logout">Logout</a>
<table>
  <tr><th>ID</th><th>Name</th><th>Class</th><th>Phone</th><th>Status</th><th>Action</th></tr>
  <?php foreach ($applications as $row): ?>
    <tr>
      <td><?= e($row["id"]) ?></td>
      <td><?= e($row["name"]) ?></td>
      <td><?= e($row["class"]) ?></td>
      <td><?= e($row["phone"]) ?></td>
      <td><?= e($row["status"]) ?></td>
      <td>
        <form method="post">
          <input type="hidden" name="id" value="<?= e($row["id"]) ?>">
          <button name="status" value="Approved">Approve</button>
          <button name="status" value="Rejected">Reject</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
