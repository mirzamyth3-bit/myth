<h1>Admission Form</h1>
<form id="form">
  <input name="name" placeholder="Student name" required>
  <label>Date of birth <input type="date" name="dob" required></label>
  <input type="number" name="class" placeholder="Class (1-10)" min="1" max="10" required>
  <input name="guardian" placeholder="Guardian name" required>
  <input name="phone" placeholder="Phone" required>
  <input name="address" placeholder="Address" required>
  <button>Submit</button>
</form>
<p id="msg"></p>

<script>
document.getElementById("form").onsubmit = function (event) {
  event.preventDefault();
  var form = this;
  fetch("index.php?page=save", { method: "POST", body: new FormData(form) })
    .then(res => res.text())
    .then(text => {
      document.getElementById("msg").innerHTML = text;
      if (text.startsWith("Submitted")) form.reset();
    });
};
</script>
