// login-aktivitas.js - login page helpers
document.addEventListener('DOMContentLoaded', function(){
  var form = document.querySelector('.form-card');
  if (!form) return;
  form.addEventListener('submit', function(e){
    var nis = form.querySelector('#nis');
    if (nis && nis.value.trim() === ''){
      e.preventDefault();
      alert('Masukkan NIS.');
      nis.focus();
    }
  });
});
