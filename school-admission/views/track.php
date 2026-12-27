<h1>Track Status</h1>
<form id="form">
  <input type="number" name="id" placeholder="Application ID" value="<?= $lastId ?: "" ?>" required>
  <label>Date of birth <input type="date" name="dob" required></label>
  <button>Check</button>
</form>
<p id="msg"></p>

<script>
document.getElementById("form").onsubmit = function (event) {
  event.preventDefault();
  fetch("index.php?page=check", { method: "POST", body: new FormData(this) })
    .then(res => res.text())
    .then(text => document.getElementById("msg").innerHTML = text);
};
</script>
