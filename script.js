function validateForm() {
  const u = document.getElementById("username").value.trim();
  const p = document.getElementById("password").value.trim();
  if (!u || !p) {
    alert("Please fill all fields!");
    return false;
  }
  return true;
}
